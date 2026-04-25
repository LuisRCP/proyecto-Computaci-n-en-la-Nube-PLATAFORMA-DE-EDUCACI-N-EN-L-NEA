<!doctype html> 
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= $title ?? 'App' ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
    <link id="theme-css" rel="stylesheet" href="<?= base_url('assets/css/app-light.css') ?>">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar__brand">
        <div class="sidebar__logo">
            <i class="fa-solid fa-graduation-cap"></i>
        </div>
        <div>
            <div class="sidebar__name">MiAcademia</div>
            <div class="sidebar__subtitle">Aprende a tu ritmo</div>
        </div>
    </div>

    <nav class="sidebar__nav">

        <!-- ADMIN -->
        <a href="<?= site_url('admin/cursos') ?>" class="sidebar__link" id="adminLink" style="display:none;">
            <i class="fa-solid fa-gear"></i>
            <span>Admin</span>
        </a>

        <a href="<?= site_url('dashboard') ?>" class="sidebar__link is-active">
            <i class="fa-solid fa-house"></i>
            <span>Inicio</span>
        </a>

        <a href="<?= site_url('mis-cursos') ?>" class="sidebar__link">
            <i class="fa-solid fa-book"></i>
            <span>Mis cursos</span>
        </a>

        <a href="<?= site_url('mis-certificados') ?>" class="sidebar__link">
            <i class="fa-solid fa-certificate"></i>
            <span>Certificados</span>
        </a>

        <a href="<?= site_url('perfil') ?>" class="sidebar__link">
            <i class="fa-solid fa-user"></i>
            <span>Perfil</span>
        </a>

    </nav>
</aside>

<!-- MAIN -->
<div class="main">

    <!-- TOPBAR -->
    <header class="topbar">

        <div class="topbar__search">
            <input type="text" placeholder="Buscar cursos, lecciones y más...">
        </div>

        <div class="topbar__actions">

            <!-- THEME -->
            <button id="toggleTheme" class="icon-btn">
                <i id="themeIcon" class="fa-solid fa-moon"></i>
            </button>

            <!-- LOGOUT -->
            <button id="logoutBtn" class="icon-btn">
                <i class="fa-solid fa-right-from-bracket"></i>
            </button>

            <!-- USER -->
            <div class="topbar__user">

                <div class="topbar__avatar">
                    <img id="topAvatar" style="display:none;">
                    <i class="fa-solid fa-user" id="avatarIcon"></i>
                </div>

                <div class="topbar__userText">
                    <strong id="userName">Usuario</strong>
                    <span id="userRole">Alumno</span>
                </div>

            </div>

        </div>

    </header>

    <!-- CONTENT -->
    <main class="content">
        <?= $this->renderSection('content') ?>
    </main>

</div>

<script>
document.addEventListener('DOMContentLoaded', () => {

    const usuario = JSON.parse(localStorage.getItem('usuario') || '{}');
    const token = localStorage.getItem('token');

    if (!token) {
        window.location.href = "<?= site_url('login') ?>";
        return;
    }

    // =====================
    // ADMIN VISIBILITY
    // =====================
    const adminLink = document.getElementById('adminLink');

    if (usuario.rol === 'admin' && adminLink) {
        adminLink.style.display = 'flex';
    }

    // =====================
    // USER DATA
    // =====================
    document.getElementById('userName').textContent =
        usuario.correo || usuario.nombre || 'Usuario';

    document.getElementById('userRole').textContent =
        usuario.rol || 'Alumno';

    // =====================
    // AVATAR
    // =====================
    const avatarImg = document.getElementById('topAvatar');
    const avatarIcon = document.getElementById('avatarIcon');

    if (usuario.imagen) {
        avatarImg.src = usuario.imagen;
        avatarImg.style.display = 'block';
        avatarIcon.style.display = 'none';
    }

    // =====================
    // THEME
    // =====================
    const themeCss = document.getElementById('theme-css');
    const themeIcon = document.getElementById('themeIcon');

    function applyTheme(theme) {
        const base = "<?= base_url('assets/css/app-') ?>";

        themeCss.href = base + theme + ".css?v=" + new Date().getTime();

        localStorage.setItem('theme', theme);

        document.body.classList.toggle('theme-dark', theme === 'dark');

        themeIcon.className = theme === 'dark'
            ? 'fa-solid fa-sun'
            : 'fa-solid fa-moon';
    }

    const storedTheme = localStorage.getItem('theme') 
        ?? usuario.tema 
        ?? 'light';

    applyTheme(storedTheme);

    document.getElementById('toggleTheme').addEventListener('click', () => {
        const current = localStorage.getItem('theme') || 'light';
        applyTheme(current === 'dark' ? 'light' : 'dark');
    });

    // =====================
    // LOGOUT
    // =====================
    document.getElementById('logoutBtn').addEventListener('click', () => {
        localStorage.clear();
        window.location.href = "<?= site_url('login') ?>";
    });

});
</script>

<style>
.topbar__avatar {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    overflow: hidden;
    display: grid;
    place-items: center;
    background: var(--avatar-bg);
    border: 1px solid var(--border);
}

#topAvatar {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
</style>

</body>
</html>