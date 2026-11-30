<?php
$pageTitle = 'Pol?tica de Privacidad | Luz Divina';
$pageDesc = 'Pol?tica de Privacidad de Luz Divina Consultas Espirituales.';
require_once __DIR__ . '/includes/header.php';
$lang = current_lang();
$config = require __DIR__ . '/config.php';
?>
<section class="page-hero"><div class="container"><span class="badge">Legal</span><h1>Pol?tica de Privacidad</h1><p>Informaci?n legal y de transparencia para tu tranquilidad.</p></div></section>
<section class="section"><div class="container"><div class="card form-wrap" style="max-width:900px;margin:0 auto">
<h2>Responsable</h2><p><strong><?= e($config['app_name']) ?></strong> es responsable del tratamiento de los datos personales recabados a trav?s de este sitio.</p>
<h2>Datos que recopilamos</h2><p>Nombre, email, tel?fono, pa?s, mensajes y datos de reserva/pedido cuando los env?as voluntariamente mediante formularios, WhatsApp o el chat.</p>
<h2>Finalidad</h2><p>Responder consultas, gestionar reservas/pedidos, prestar soporte y mejorar la experiencia del usuario. No vendemos tus datos a terceros.</p>
<h2>Base legal</h2><p>Consentimiento del usuario, ejecuci?n de la relaci?n contractual/precontractual y cumplimiento de obligaciones legales.</p>
<h2>Conservaci?n</h2><p>Los datos se conservan el tiempo necesario para la finalidad y obligaciones legales aplicables.</p>
<h2>Derechos</h2><p>Puedes solicitar acceso, rectificaci?n, supresi?n, oposici?n, limitaci?n o portabilidad escribiendo desde la p?gina de <a href="/contact.php?lang=<?= e($lang) ?>">contacto</a>.</p>
<p class="muted" style="margin-top:1.5rem">?ltima actualizaci?n: <?= date('Y-m-d') ?></p>
</div></div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
