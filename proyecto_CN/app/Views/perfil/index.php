<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="perfil-container">

    <h2 class="section-title">
        <i class="fa-solid fa-user"></i>
        Perfil
    </h2>

    <div class="perfil-card">

        <!-- AVATAR -->
        <div class="avatar-section">

            <div class="avatar-wrapper">
                <img id="avatarPreview" src="" alt="avatar">

                <!-- ICONO fallback -->
                <div id="avatarFallback" class="avatar-fallback">
                    <i class="fa-solid fa-user"></i>
                </div>
            </div>

            <input type="file" id="avatarInput" accept="image/*" hidden>

            <button class="btn-secondary" onclick="document.getElementById('avatarInput').click()">
                <i class="fa-solid fa-camera"></i>
                Cambiar foto
            </button>

        </div>

        <!-- FORM -->
        <div class="perfil-form">

            <label>Correo electrónico</label>
            <input type="email" id="correo">

            <button class="btn-primary" onclick="guardarPerfil()">
                <i class="fa-solid fa-save"></i>
                Guardar cambios
            </button>

        </div>

    </div>

</div>

<script>
const token = localStorage.getItem('token');

async function cargarPerfil() {

    const res = await fetch("<?= site_url('api/perfil') ?>", {
        headers: { 'Authorization': 'Bearer ' + token }
    });

    const data = await res.json();

    if (data.usuario) {

        document.getElementById('correo').value = data.usuario.correo || '';

        const avatar = data.usuario.imagen;

        if (avatar) {
            document.getElementById('avatarPreview').src = avatar;
            document.getElementById('avatarPreview').style.display = 'block';
            document.getElementById('avatarFallback').style.display = 'none';
        } else {
            document.getElementById('avatarPreview').style.display = 'none';
            document.getElementById('avatarFallback').style.display = 'flex';
        }
    }
}

async function guardarPerfil() {

    const correo = document.getElementById('correo').value;

    const res = await fetch("<?= site_url('api/perfil/actualizar') ?>", {
        method: 'POST',
        headers: {
            'Authorization': 'Bearer ' + token,
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ correo })
    });

    const data = await res.json();

    alert(data.message || 'Perfil actualizado');
}

document.getElementById('avatarInput').addEventListener('change', async (e) => {

    const file = e.target.files[0];
    if (!file) return;

    const formData = new FormData();
    formData.append('avatar', file);

    const res = await fetch("<?= site_url('api/perfil/avatar') ?>", {
        method: 'POST',
        headers: {
            'Authorization': 'Bearer ' + token
        },
        body: formData
    });

    const data = await res.json();

    if (data.imagen) {
        document.getElementById('avatarPreview').src = data.imagen;
        document.getElementById('avatarPreview').style.display = 'block';
        document.getElementById('avatarFallback').style.display = 'none';

        // actualizar localStorage
        let usuario = JSON.parse(localStorage.getItem('usuario') || '{}');
        usuario.imagen = data.imagen;
        localStorage.setItem('usuario', JSON.stringify(usuario));
    }
});

cargarPerfil();
</script>

<style>
.perfil-container {
    max-width: 800px;
}

.perfil-card {
    display: flex;
    gap: 40px;
    margin-top: 20px;
    background: var(--card-bg);
    padding: 24px;
    border-radius: 16px;
    border: 1px solid var(--border);
}

/* AVATAR */
.avatar-section {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
}

.avatar-wrapper {
    width: 120px;
    height: 120px;
    position: relative;
}

.avatar-wrapper img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
}

.avatar-fallback {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    background: var(--chip-bg);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    color: var(--muted);
}

/* FORM */
.perfil-form {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.perfil-form input {
    padding: 10px;
    border-radius: 10px;
    border: 1px solid var(--border);
}

/* BOTONES */
.btn-primary {
    background: #2563eb;
    color: #fff;
    padding: 10px 16px;
    border-radius: 10px;
    border: none;
    cursor: pointer;
    width: fit-content;
}

.btn-secondary {
    background: var(--chip-bg);
    border: none;
    padding: 8px 12px;
    border-radius: 10px;
    cursor: pointer;
}

/* RESPONSIVE */
@media (max-width: 700px) {
    .perfil-card {
        flex-direction: column;
        align-items: center;
    }
}
</style>

<?= $this->endSection() ?>