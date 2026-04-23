<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-shell">

    <h2 class="section-title">
        <i class="fa-solid fa-book"></i>
        Mis cursos
    </h2>

    <h3 class="sub-title">Aquí verás los cursos en los que estás inscrito y haz finalizado</h3>
    <div id="cursosProgreso" class="course-grid"></div>

    <h3 class="sub-title" style="margin-top:30px;">Completados</h3>
    <div id="cursosCompletados" class="course-grid"></div>

</div>

<script>
const token = localStorage.getItem('token');

async function cargarMisCursos() {

    const res = await fetch("<?= site_url('api/cursos/mis-cursos') ?>", {
        headers: {
            'Authorization': 'Bearer ' + token
        }
    });

    const data = await res.json();

    const cursos = data.cursos || [];

    const enProgreso = cursos.filter(c => Number(c.progreso) < 100);
    const completados = cursos.filter(c => Number(c.progreso) >= 100);

    renderCursos(enProgreso, 'cursosProgreso');
    renderCursos(completados, 'cursosCompletados');
}

function renderCursos(lista, containerId) {

    const container = document.getElementById(containerId);

    container.innerHTML = lista.map(curso => {

        const progreso = Number(curso.progreso || 0);

        return `
            <div class="course-card" onclick="irCurso(${curso.curso_id})">

                <div class="course-card__thumb"></div>

                <div class="course-card__body">

                    <h3 class="course-card__title">${curso.nombre}</h3>
                    <div class="course-card__meta">${curso.descripcion || ''}</div>

                    <div class="progress">
                        <div class="progress__bar" style="width:${progreso}%"></div>
                    </div>

                    <div class="course-card__footer">
                        <span>${progreso.toFixed(1)}% completado</span>
                        <span class="badge">
                            ${progreso >= 100 ? 'Completado' : 'Continuar'}
                        </span>
                    </div>

                </div>

            </div>
        `;
    }).join('');
}

function irCurso(id) {
    window.location.href = "<?= site_url('curso') ?>/" + id;
}

cargarMisCursos();
</script>

<style>
.sub-title {
    margin: 10px 0;
    font-size: 1rem;
    color: var(--muted);
}
</style>

<?= $this->endSection() ?>