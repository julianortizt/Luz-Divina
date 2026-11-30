<?php
$pageTitle = 'Pol?tica de Cookies | Luz Divina';
$pageDesc = 'Pol?tica de Cookies de Luz Divina Consultas Espirituales.';
require_once __DIR__ . '/includes/header.php';
$lang = current_lang();
$config = require __DIR__ . '/config.php';
?>
<section class="page-hero"><div class="container"><span class="badge">Legal</span><h1>Pol?tica de Cookies</h1><p>Informaci?n legal y de transparencia para tu tranquilidad.</p></div></section>
<section class="section"><div class="container"><div class="card form-wrap" style="max-width:900px;margin:0 auto">
<h2>Qu? son las cookies</h2><p>Las cookies son peque?os archivos que se almacenan en tu dispositivo para recordar preferencias y mejorar la experiencia.</p>
<h2>Cookies usadas</h2><ul class="list-check"><li><strong>Esenciales:</strong> idioma, sesi?n, consentimiento de cookies y carrito.</li><li><strong>Anal?ticas/marketing (opcionales):</strong> Google Analytics o Meta Pixel, solo si se configuran y aceptas el aviso.</li></ul>
<h2>Gesti?n</h2><p>Puedes aceptar o rechazar cookies no esenciales desde el banner. Tambi?n puedes eliminarlas desde la configuraci?n de tu navegador.</p>
<h2>Contacto</h2><p>Para dudas sobre cookies, usa la p?gina de <a href="/contact.php?lang=<?= e($lang) ?>">contacto</a>.</p>
<p class="muted" style="margin-top:1.5rem">?ltima actualizaci?n: <?= date('Y-m-d') ?></p>
</div></div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
