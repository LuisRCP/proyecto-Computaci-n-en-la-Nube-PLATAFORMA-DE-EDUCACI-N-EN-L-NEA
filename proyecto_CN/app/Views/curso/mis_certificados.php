<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-shell">

    <h2 class="section-title">
        <i class="fa-solid fa-certificate"></i>
        Mis certificados
    </h2>

    <div id="certGrid" class="course-grid"></div>

</div>

<script>
const token = localStorage.getItem('token');

async function cargarCertificados() {

    const res = await fetch("<?= site_url('api/certificados') ?>", {
        headers: {
            'Authorization': 'Bearer ' + token
        }
    });

    const data = await res.json();

    const lista = data.certificados || [];

    renderCertificados(lista);
}

function renderCertificados(lista) {

    const container = document.getElementById('certGrid');

    if (!lista.length) {
        container.innerHTML = `
            <p style="color:var(--muted)">
                Aún no tienes certificados
            </p>
        `;
        return;
    }

    container.innerHTML = lista.map(cert => {

        return `
            <div class="cert-grid">
                ${lista.map(cert => `
                    <div class="cert-card">

                        <div class="cert-badge">
                            <i class="fa-solid fa-certificate"></i>
                            Certificado
                        </div>

                        <div class="cert-card__title">
                            ${cert.nombre}
                        </div>

                        <div class="cert-card__meta">
                            Certificado generado correctamente
                        </div>

                        <div class="cert-card__actions">

                            <button class="cert-btn" onclick="verCert('${cert.url_archivo}')">
                                <i class="fa-solid fa-eye"></i>
                                Ver
                            </button>

                            <a class="cert-btn cert-btn--download" href="${cert.url_archivo}" target="_blank">
                                <i class="fa-solid fa-download"></i>
                                Descargar
                            </a>

                        </div>

                    </div>
                `).join('')}
            </div>
        `;
    }).join('');
}

function verCert(url) {
    window.open(url, '_blank');
}

cargarCertificados();
</script>

<?= $this->endSection() ?>