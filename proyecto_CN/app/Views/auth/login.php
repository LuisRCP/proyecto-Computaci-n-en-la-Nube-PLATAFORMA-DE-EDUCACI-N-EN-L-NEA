<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión</title>

    <!-- Tema -->
    <link id="theme-css" rel="stylesheet" href="<?= base_url('assets/css/auth-light.css') ?>">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        .theme-toggle {
            position: absolute;
            top: 16px;
            right: 16px;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            background: rgba(0,0,0,0.05);
            transition: all 0.2s ease;
        }

        body.dark .theme-toggle {
            background: rgba(255,255,255,0.1);
        }

        .theme-toggle:hover {
            transform: scale(1.1);
        }

        .auth-card {
            position: relative;
        }
    </style>
</head>
<body class="auth-page">

    <main class="auth-card">

        <!-- 🌙☀️ Toggle -->
        <button id="toggleTheme" class="theme-toggle">
            <i id="themeIcon" class="fa-solid fa-moon"></i>
        </button>

        <div class="auth-header">
            <h1>Bienvenido</h1>
            <p>Inicia sesión para continuar</p>
        </div>

        <form id="loginForm" class="auth-form">
            <input type="email" name="correo" placeholder="Correo" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <button type="submit">Entrar</button>
        </form>

        <p id="msg" class="msg"></p>

        <p class="auth-link">
            ¿No tienes cuenta? <a href="<?= site_url('register') ?>">Regístrate</a>
        </p>
    </main>

    <script>
        const themeCss = document.getElementById('theme-css');
        const toggleThemeBtn = document.getElementById('toggleTheme');
        const themeIcon = document.getElementById('themeIcon');

        function applyTheme(theme) {
            themeCss.href = "<?= base_url('assets/css/auth-') ?>" + theme + ".css";
            localStorage.setItem('theme', theme);

            // Clase en body (útil para estilos)
            document.body.classList.toggle('dark', theme === 'dark');

            // Cambiar icono
            if (theme === 'dark') {
                themeIcon.className = 'fa-solid fa-sun';
            } else {
                themeIcon.className = 'fa-solid fa-moon';
            }
        }

        // Inicial
        const storedTheme = localStorage.getItem('theme') || 'light';
        applyTheme(storedTheme);

        // Toggle
        toggleThemeBtn.addEventListener('click', () => {
            const current = localStorage.getItem('theme');
            const next = current === 'dark' ? 'light' : 'dark';
            applyTheme(next);
        });

        // LOGIN
        document.getElementById('loginForm').addEventListener('submit', async (e) => {
            e.preventDefault();

            const form = e.target;

            const payload = {
                correo: form.correo.value.trim(),
                password: form.password.value
            };

            const res = await fetch("<?= site_url('api/login') ?>", {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });

            const data = await res.json();

            if (data.status !== 200) {
                document.getElementById('msg').textContent = data.message || 'Error al iniciar sesión';
                return;
            }

            localStorage.setItem('token', data.token);
            localStorage.setItem('usuario', JSON.stringify(data.usuario));

            if (data.usuario?.tema) {
                localStorage.setItem('theme', data.usuario.tema);
                applyTheme(data.usuario.tema);
            }

            window.location.href = "<?= site_url('dashboard') ?>";
        });
    </script>
</body>
</html>