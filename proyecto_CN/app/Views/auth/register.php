<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registro</title>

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
            <h1>Crear cuenta</h1>
            <p>Regístrate para comenzar</p>
        </div>

        <form id="registerForm" class="auth-form">
            <input type="text" name="nombre" placeholder="Nombre" required>
            <input type="text" name="apellido_paterno" placeholder="Apellido paterno" required>
            <input type="text" name="apellido_materno" placeholder="Apellido materno">
            <input type="email" name="correo" placeholder="Correo" required>
            <input type="password" name="password" placeholder="Contraseña" required>

            <select name="tema">
                <option value="light">Light</option>
                <option value="dark">Dark</option>
            </select>

            <button type="submit">Registrarme</button>
        </form>

        <p id="msg" class="msg"></p>

        <p class="auth-link">
            ¿Ya tienes cuenta? <a href="<?= site_url('login') ?>">Inicia sesión</a>
        </p>
    </main>

    <script>
        const themeCss = document.getElementById('theme-css');
        const toggleThemeBtn = document.getElementById('toggleTheme');
        const themeIcon = document.getElementById('themeIcon');

        function applyTheme(theme) {
            themeCss.href = "<?= base_url('assets/css/auth-') ?>" + theme + ".css";
            localStorage.setItem('theme', theme);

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

        // REGISTER
        document.getElementById('registerForm').addEventListener('submit', async (e) => {
            e.preventDefault();

            const form = e.target;

            const payload = {
                nombre: form.nombre.value.trim(),
                apellido_paterno: form.apellido_paterno.value.trim(),
                apellido_materno: form.apellido_materno.value.trim(),
                correo: form.correo.value.trim(),
                password: form.password.value,
                tema: localStorage.getItem('theme') // 🔥 importante
            };

            const res = await fetch("<?= site_url('api/register') ?>", {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });

            const data = await res.json();

            if (data.status !== 201) {
                document.getElementById('msg').textContent = data.message || 'Error al registrar';
                return;
            }

            localStorage.setItem('token', data.token);
            localStorage.setItem('usuario', JSON.stringify(data.usuario || {}));

            window.location.href = "<?= site_url('dashboard') ?>";
        });
    </script>
</body>
</html>