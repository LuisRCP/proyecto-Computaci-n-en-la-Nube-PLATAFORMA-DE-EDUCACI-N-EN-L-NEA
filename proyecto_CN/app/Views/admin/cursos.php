<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-shell">

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h2 class="section-title">Administrar cursos</h2>

        <button class="btn" onclick="abrirModalCurso()">
            <i class="fa-solid fa-plus"></i> Nuevo curso
        </button>
    </div>

    <div id="cursosGrid" class="course-grid"></div>

</div>

<div id="modalCurso" class="modal hidden">
    <div class="modal-card">

        <div class="modal-header">
            <i class="fa-solid fa-book"></i>
            Crear curso

            <button class="modal-close" onclick="cerrarModal('modalCurso')">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="modal-body">

            <input id="cursoNombre" placeholder="Nombre del curso">

            <textarea id="cursoDesc" placeholder="Descripción"></textarea>

            <select id="cursoProfesor"></select>

        </div>

        <div class="modal-footer">
            <button class="btn" onclick="crearCurso()">
                <i class="fa-solid fa-floppy-disk"></i>
                Guardar
            </button>
        </div>

    </div>
</div>

<div id="modalLecciones" class="modal hidden">
    <div class="modal-card modal-card--wide">

        <div class="modal-header">
            <i class="fa-solid fa-play"></i>
            <span id="tituloCurso"></span>

            <button class="modal-close" onclick="cerrarModal('modalLecciones')">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- BODY -->
        <div class="modal-body">

            <!-- LISTA -->
            <div id="listaLecciones" style="display:flex; flex-direction:column; gap:8px;"></div>

            <hr>

            <!-- FORM -->
            <h4 style="margin:10px 0 4px;">Agregar lección</h4>

            <input id="lecTitulo" placeholder="Título de la lección">

            <select id="lecCarpeta">
                <option value="php">PHP</option>
                <option value="js">JavaScript</option>
            </select>

            <input type="file" id="lecFile" accept="video/mp4">

            <p id="duracionPreview" style="font-size:12px; color:var(--muted);"></p>

        </div>

        <!-- FOOTER -->
        <div class="modal-footer">

            <button class="btn" onclick="crearLeccion()">
                <i class="fa-solid fa-upload"></i>
                Subir video
            </button>

        </div>

    </div>
</div>

<script>
const token = localStorage.getItem('token');
let cursoActual = null;

function cerrarModal(id) {
    document.getElementById(id).classList.add('hidden');
}   

document.querySelectorAll('.modal').forEach(modal => {
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.classList.add('hidden');
        }
    });
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.modal').forEach(m => {
            m.classList.add('hidden');
        });
    }
});
// ================== CURSOS ==================

async function cargarCursos() {

    const res = await fetch("<?= site_url('api/admin/cursos') ?>", {
        headers: { Authorization: 'Bearer ' + token }
    });

    const data = await res.json();

    const grid = document.getElementById('cursosGrid');

    grid.innerHTML = data.cursos.map(c => `
        <div class="course-card">
            <div class="course-card__body">

                <h3>${c.nombre}</h3>
                <p>${c.descripcion || ''}</p>

                <div style="margin-top:10px;">
                    <button class="btn btn-primary" onclick="verLecciones(${c.curso_id}, '${c.nombre}')">
                        <i class="fa-solid fa-play"></i>
                        Ver lecciones
                    </button>

                    <button class="btn btn-danger" onclick="eliminarCurso(${c.curso_id})">
                        <i class="fa-solid fa-trash"></i>
                        Eliminar
                    </button>
                </div>

            </div>
        </div>
    `).join('');
}

// ================== PROFESORES ==================

async function cargarProfesores() {

    const res = await fetch("<?= site_url('api/admin/profesores') ?>", {
        headers: { Authorization: 'Bearer ' + token }
    });

    const data = await res.json();

    const select = document.getElementById('cursoProfesor');

    select.innerHTML = data.profesores.map(p => `
        <option value="${p.profesor_id}">
            ${p.correo}
        </option>
    `).join('');
}

// ================== CURSO ==================

function abrirModalCurso() {
    document.getElementById('modalCurso').classList.remove('hidden');
    cargarProfesores();
}

async function crearCurso() {

    const nombre = document.getElementById('cursoNombre').value;
    const descripcion = document.getElementById('cursoDesc').value;
    const profesor_id = document.getElementById('cursoProfesor').value;

    await fetch("<?= site_url('api/admin/cursos') ?>", {
        method: 'POST',
        headers: {
            'Authorization': 'Bearer ' + token,
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ nombre, descripcion, profesor_id })
    });

    location.reload();
}

async function eliminarCurso(id) {

    await fetch(`<?= site_url('api/admin/cursos/') ?>${id}`, {
        method: 'DELETE',
        headers: { Authorization: 'Bearer ' + token }
    });

    cargarCursos();
}

// ================== LECCIONES ==================

async function verLecciones(id, nombre) {

    cursoActual = id;

    document.getElementById('tituloCurso').textContent = nombre;
    document.getElementById('modalLecciones').classList.remove('hidden');

    cargarLecciones();
}

async function cargarLecciones() {

    const res = await fetch(`<?= site_url('api/admin/cursos/') ?>${cursoActual}/lecciones`, {
        headers: { Authorization: 'Bearer ' + token }
    });

    const data = await res.json();

    const lista = document.getElementById('listaLecciones');

    lista.innerHTML = data.lecciones.map(l => `
        <div class="leccion-item">
            ${l.orden}. ${l.titulo}

            <button onclick="eliminarLeccion(${l.leccion_id})">
                X
            </button>
        </div>
    `).join('');
}

// ================== DETECTAR DURACIÓN ==================

document.getElementById('lecFile').addEventListener('change', function(e) {

    const file = e.target.files[0];
    if (!file) return;

    const video = document.createElement('video');
    video.preload = 'metadata';

    video.onloadedmetadata = function() {
        URL.revokeObjectURL(video.src);

        const duracion = Math.floor(video.duration);

        document.getElementById('duracionPreview').textContent =
            "Duración: " + duracion + " segundos";

        video.dataset.duracion = duracion;
    };

    video.src = URL.createObjectURL(file);
});

// ================== SUBIR VIDEO ==================

async function crearLeccion() {

    const titulo = document.getElementById('lecTitulo').value;
    const carpeta = document.getElementById('lecCarpeta').value;
    const file = document.getElementById('lecFile').files[0];

    if (!file) {
        alert('Selecciona un video');
        return;
    }

    const videoTemp = document.createElement('video');
    videoTemp.src = URL.createObjectURL(file);

    await new Promise(resolve => {
        videoTemp.onloadedmetadata = resolve;
    });

    const duracion = Math.floor(videoTemp.duration);

    const formData = new FormData();
    formData.append('curso_id', cursoActual);
    formData.append('titulo', titulo);
    formData.append('carpeta', carpeta);
    formData.append('duracion_segundos', duracion);
    formData.append('video', file);

    await fetch("<?= site_url('api/admin/lecciones/upload') ?>", {
        method: 'POST',
        headers: {
            'Authorization': 'Bearer ' + token
        },
        body: formData
    });

    document.getElementById('lecFile').value = '';
    document.getElementById('duracionPreview').textContent = '';

    cargarLecciones();
}

async function eliminarLeccion(id) {

    await fetch(`<?= site_url('api/admin/lecciones/') ?>${id}`, {
        method: 'DELETE',
        headers: { Authorization: 'Bearer ' + token }
    });

    cargarLecciones();
}

// INIT
cargarCursos();
</script>

<style>
.modal {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,.6);
    display: flex;
    align-items: center;
    justify-content: center;
}

.hidden { display: none; }

.modal-content {
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    width: 400px;
}

.modal-content.wide {
    width: 600px;
}

input, textarea, select {
    width: 100%;
    margin-bottom: 10px;
    padding: 8px;
}

button {
    padding: 8px 12px;
    cursor: pointer;
}
</style>

<?= $this->endSection() ?>