<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="curso-layout">

    <!-- VIDEO -->
    <div class="curso-video">

        <div class="video-player" id="videoPlayer">
            <div class="video-placeholder">
                <i class="fa-solid fa-play"></i>
                <p>Selecciona una lección</p>
            </div>
        </div>

        <div class="video-info">
            <h2 id="leccionTitulo">Selecciona una lección</h2>
        </div>

    </div>

    <!-- SIDEBAR -->
    <aside class="curso-sidebar">

        <h3>Contenido del curso</h3>

        <div id="leccionesList"></div>

    </aside>

</div>

<!-- MODAL RATING -->
<div id="ratingModal" class="modal hidden">
    <div class="modal-card">

        <div class="modal-header">
            <i class="fa-solid fa-star"></i>
            <span>Califica el curso</span>
        </div>

        <div class="modal-body">
            <div class="stars" id="starsContainer"></div>

            <textarea id="comentario" placeholder="Escribe tu opinión"></textarea>
        </div>

        <div class="modal-footer">
            <button class="btn-primary" onclick="enviarRating()">
                <i class="fa-solid fa-paper-plane"></i>
                Enviar
            </button>
        </div>

    </div>
</div>

<!-- MODAL CERTIFICADO -->
<div id="certModal" class="modal hidden">
    <div class="modal-card modal-card--wide">

        <div class="modal-header">
            <i class="fa-solid fa-certificate"></i>
            <span>Certificado</span>
        </div>

        <div class="modal-body iframe-body">
            <iframe id="certFrame"></iframe>
        </div>

        <div class="modal-footer">
            <a id="downloadCert" target="_blank" class="btn-primary">
                <i class="fa-solid fa-download"></i>
                Descargar
            </a>
        </div>

    </div>
</div>

<script>
    const cursoId = <?= $curso_id ?>;
    const token = localStorage.getItem('token');

    const leccionesList = document.getElementById('leccionesList');
    const videoPlayer = document.getElementById('videoPlayer');
    const leccionTitulo = document.getElementById('leccionTitulo');

    let lecciones = [];
    
    document.getElementById('certModal').addEventListener('click', (e) => {
        if (e.target.id === 'certModal') {
            e.currentTarget.classList.add('hidden');
        }
    });

    function precargarRating(data) {
        if (!data) return;
        rating = data.estrellas || 0;
        pintarEstrellas(rating);
        document.getElementById('comentario').value = data.comentario || '';
    }

    function renderLecciones(lista) {

        leccionesList.innerHTML = lista.map(l => {

            return `
                <div class="leccion-item 
                    ${l.desbloqueada ? '' : 'bloqueada'} 
                    ${l.completada ? 'completada' : ''}"
                    onclick="abrirLeccion(${l.id})"
                >
                    <div class="leccion-icon">
                        ${
                            l.completada
                            ? '<i class="fa-solid fa-check"></i>'
                            : '<i class="fa-solid fa-play"></i>'
                        }
                    </div>

                    <div class="leccion-info">
                        <div class="leccion-titulo">${l.titulo}</div>
                        <div class="leccion-meta">
                            ${l.desbloqueada ? 'Disponible' : 'Bloqueada'}
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    }

    function abrirLeccion(id) {

        const leccion = lecciones.find(l => Number(l.id) === Number(id));

        if (!leccion.desbloqueada) {
            alert('Debes completar la lección anterior');
            return;
        }

        leccionTitulo.textContent = leccion.titulo;

        videoPlayer.innerHTML = `
            <div class="video-wrapper">
                <video id="videoActual" controls autoplay>
                    <source src="/${leccion.url_video}" type="video/mp4">
                </video>

                <div id="nextOverlay" class="next-overlay hidden">
                    <div class="next-box">
                        <svg class="progress-ring" width="80" height="80">
                            <circle cx="40" cy="40" r="35" />
                        </svg>
                        <p>Siguiente video en <span id="countdown">5</span></p>
                    </div>
                </div>
            </div>
        `;

        const video = document.getElementById('videoActual');

        video.addEventListener('ended', async () => {

            await completarLeccion(leccion.id);

            iniciarCountdown(leccion.id);
        });
    }

    function iniciarCountdown(idActual) {

        const overlay = document.getElementById('nextOverlay');
        const countdownEl = document.getElementById('countdown');
        const circle = document.querySelector('.progress-ring circle');

        overlay.classList.remove('hidden');

        let tiempo = 5;
        const total = 5;

        const radius = 35;
        const circumference = 2 * Math.PI * radius;

        circle.style.strokeDasharray = circumference;

        const interval = setInterval(() => {

            tiempo--;
            countdownEl.textContent = tiempo;

            const progreso = (total - tiempo) / total;
            const offset = circumference - progreso * circumference;

            circle.style.strokeDashoffset = offset;

            if (tiempo <= 0) {
                clearInterval(interval);

                const index = lecciones.findIndex(l => Number(l.id) === Number(idActual));
                const siguiente = lecciones[index + 1];

                if (siguiente && siguiente.desbloqueada) {
                    abrirLeccion(siguiente.id);
                } else {
                    overlay.classList.add('hidden');
                }
            }

        }, 1000);
    }

    let rating = 0;

    function abrirModalRating() {
        document.getElementById('ratingModal').classList.remove('hidden');

        const container = document.getElementById('starsContainer');
        container.innerHTML = '';

        for (let i = 1; i <= 5; i++) {
            const star = document.createElement('i');
            star.className = 'fa-solid fa-star';

            star.onclick = () => {
                rating = i;
                pintarEstrellas(i);
            };

            container.appendChild(star);
        }
    }

    function pintarEstrellas(n) {
        document.querySelectorAll('#starsContainer i').forEach((el, index) => {
            el.classList.toggle('active', index < n);
        });
    }
    async function completarLeccion(id) {

        const res = await fetch(`<?= site_url('api/lecciones/') ?>${id}/completar`, {
            method: 'POST',
            headers: {
                'Authorization': 'Bearer ' + token
            }
        });

        const data = await res.json();

        cargarLecciones();

        // CLAVE: detectar curso terminado
        if (data.progreso >= 100) {
            abrirModalRating();
        }
    }

    async function cargarLecciones() {

        const res = await fetch(`<?= site_url('api/cursos/') ?>${cursoId}/lecciones`, {
            headers: {
                'Authorization': 'Bearer ' + token
            }
        });

        const data = await res.json();

        lecciones = data.lecciones || [];

        renderLecciones(lecciones);
    }

    async function enviarRating() {

        const comentario = document.getElementById('comentario').value;

        await fetch(`<?= site_url('api/cursos/') ?>${cursoId}/calificar`, {
            method: 'POST',
            headers: {
                'Authorization': 'Bearer ' + token,
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                estrellas: rating,
                comentario
            })
        });

        document.getElementById('ratingModal').classList.add('hidden');

        generarCertificado();
    }
    async function generarCertificado() {

        const res = await fetch(`<?= site_url('api/cursos/') ?>${cursoId}/certificado`, {
            headers: {
                'Authorization': 'Bearer ' + token
            }
        });

        const data = await res.json();

        const modal = document.getElementById('certModal');
        const frame = document.getElementById('certFrame');
        const download = document.getElementById('downloadCert');

        frame.src = data.url;
        download.href = data.url;

        modal.classList.remove('hidden');
    }

    cargarLecciones();
</script>

<style>
.curso-layout {
    display: grid;
    grid-template-columns: 1fr 320px;
    gap: 20px;
}

.curso-video {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.video-player {
    background: #000;
    height: 420px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.video-placeholder {
    color: #fff;
    text-align: center;
}

.video-placeholder i {
    font-size: 40px;
}

.video-info h2 {
    margin: 0;
}

.curso-sidebar {
    border-left: 1px solid #ccc;
    padding-left: 10px;
}

.leccion-item {
    display: flex;
    gap: 10px;
    padding: 10px;
    border-radius: 10px;
    cursor: pointer;
    margin-bottom: 8px;
}

.leccion-item:hover {
    background: rgba(0,0,0,0.05);
}

.leccion-item.bloqueada {
    opacity: 0.5;
    cursor: not-allowed;
}

.leccion-item.completada {
    border-left: 4px solid green;
}

.leccion-icon {
    width: 30px;
}

.leccion-titulo {
    font-weight: bold;
}
</style>

<?= $this->endSection() ?>