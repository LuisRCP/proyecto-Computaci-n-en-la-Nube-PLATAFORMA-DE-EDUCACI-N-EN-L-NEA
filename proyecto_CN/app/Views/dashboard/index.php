<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="page-shell">
    <section class="hero">
        <h1>Bienvenido a tu plataforma de aprendizaje</h1>
        <p>
            Aquí verás tus cursos, tu progreso y el contenido disponible en tu cuenta.
        </p>
    </section>

    <div style="display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap; margin-bottom:14px;">
        <div>
            <h2 class="section-title" style="margin-bottom:6px;">Mis cursos</h2>
            <p style="margin:0; color:var(--muted);">Busca, retoma y continúa tu aprendizaje.</p>
        </div>

        <div class="topbar__search" style="max-width:420px; width:100%;">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input id="searchInput" type="text" placeholder="Buscar cursos">
        </div>
    </div>

    <div id="statusMsg" style="margin: 8px 0 18px; color: var(--muted);"></div>

    <div id="coursesGrid" class="course-grid"></div>
</div>

<script>
    const token = localStorage.getItem('token');

    const statusMsg = document.getElementById('statusMsg');
    const coursesGrid = document.getElementById('coursesGrid');
    const searchInput = document.getElementById('searchInput');

    let cursos = [];

    function escapeHtml(text) {
        return String(text ?? '')
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }

    function getInitials(nombre) {
        if (!nombre) return 'AC';
        return nombre
            .split(' ')
            .filter(Boolean)
            .slice(0, 2)
            .map(p => p[0].toUpperCase())
            .join('');
    }

    function irACurso(id) {
        window.location.href = `<?= base_url('curso') ?>/${id}`;
    }

    function courseCard(curso) {
        const nombre = curso.nombre || 'Curso sin nombre';
        const descripcion = curso.descripcion || 'Sin descripción disponible.';
        const imagen = curso.imagen ? curso.imagen : '';
        const progreso = Number(curso.progreso ?? 0);
        const porcentaje = Math.max(0, Math.min(100, progreso));

        const thumbStyle = imagen
            ? `background-image:url('${escapeHtml(imagen)}'); background-size:cover; background-position:center;`
            : '';

        return `
            <article class="course-card" onclick="irACurso(${curso.curso_id})">
                <div class="course-card__thumb" style="${thumbStyle}">
                    ${!imagen ? `<div style="height:100%; display:grid; place-items:center; color:#fff; font-size:2rem; font-weight:800;">${escapeHtml(getInitials(nombre))}</div>` : ''}
                </div>

                <div class="course-card__body">
                    <div class="course-card__tag">
                        <i class="fa-solid fa-play"></i>
                        Curso
                    </div>

                    <h3 class="course-card__title">${escapeHtml(nombre)}</h3>
                    <div class="course-card__meta">${escapeHtml(descripcion)}</div>

                    <div class="progress">
                        <div class="progress__bar" style="width:${porcentaje}%"></div>
                    </div>

                    <div class="course-card__footer">
                        <span>${porcentaje}% completado</span>
                        <span class="badge">Ver curso</span>
                    </div>
                </div>
            </article>
        `;
    }

    function renderCursos(lista) {
        const q = searchInput.value.trim().toLowerCase();

        const filtrados = lista.filter(curso => {
            const nombre = String(curso.nombre || '').toLowerCase();
            const descripcion = String(curso.descripcion || '').toLowerCase();
            return nombre.includes(q) || descripcion.includes(q);
        });

        if (!filtrados.length) {
            coursesGrid.innerHTML = `
                <div class="card" style="grid-column:1/-1;">
                    <h3 style="margin:0 0 6px;">No hay cursos para mostrar</h3>
                    <p style="margin:0; color:var(--muted);">
                        ${q ? 'No coinciden con tu búsqueda.' : 'Todavía no tienes cursos disponibles.'}
                    </p>
                </div>
            `;
            return;
        }

        coursesGrid.innerHTML = filtrados.map(courseCard).join('');
    }

    async function cargarCursos() {
        if (!token) {
            window.location.href = "<?= site_url('login') ?>";
            return;
        }

        statusMsg.textContent = 'Cargando tus cursos...';

        try {
            const res = await fetch("<?= site_url('api/cursos') ?>", {
                headers: {
                    'Authorization': 'Bearer ' + token
                }
            });

            const data = await res.json();

            if (data.status === 401 || data.status === 403) {
                localStorage.removeItem('token');
                window.location.href = "<?= site_url('login') ?>";
                return;
            }

            cursos = Array.isArray(data.cursos) ? data.cursos : [];

            statusMsg.textContent = cursos.length
                ? `Tienes ${cursos.length} curso(s) disponible(s).`
                : 'No tienes cursos disponibles por ahora.';

            renderCursos(cursos);
        } catch (error) {
            console.error(error);
            statusMsg.textContent = 'No se pudieron cargar los cursos.';
        }
    }

    searchInput.addEventListener('input', () => renderCursos(cursos));

    cargarCursos();
</script>
<?= $this->endSection() ?>