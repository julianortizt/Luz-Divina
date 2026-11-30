<?php
$pageTitle = 'Aviso Legal | Luz Divina';
$pageDesc = 'Aviso Legal de Luz Divina Consultas Espirituales.';
require_once __DIR__ . '/includes/header.php';
$lang = current_lang();
$config = require __DIR__ . '/config.php';
?>
<section class="page-hero"><div class="container"><span class="badge">Legal</span><h1>Aviso Legal</h1><p>Informaci?n legal y de transparencia para tu tranquilidad.</p></div></section>
<section class="section"><div class="container"><div class="card form-wrap" style="max-width:900px;margin:0 auto">
<h2>Datos identificativos</h2><p>En cumplimiento con la normativa vigente, se informa que este sitio web es operado por <strong><?= e($config['app_name']) ?></strong>. Para cualquier consulta, utiliza la p?gina de <a href="/contact.php?lang=<?= e($lang) ?>">contacto</a> o WhatsApp.</p>
<h2>Objeto</h2><p>Este sitio ofrece servicios de orientaci?n espiritual y lectura de baraja espa?ola, as? como productos relacionados. La informaci?n ofrecida tiene car?cter orientativo y espiritual.</p>
<h2>Responsabilidad</h2><p>No se realizan promesas absolutas ni se sustituyen servicios m?dicos, legales, financieros o psicol?gicos profesionales. El usuario es responsable del uso que haga de la informaci?n.</p>
<h2>Propiedad intelectual</h2><p>Los contenidos, dise?o, logos y textos son propiedad de sus titulares o se usan con licencia. Queda prohibida su reproducci?n sin autorizaci?n.</p>
<h2>Legislaci?n aplicable</h2><p>Este aviso se rige por la legislaci?n aplicable en Espa?a y la normativa europea correspondiente.</p>
<p class="muted" style="margin-top:1.5rem">?ltima actualizaci?n: <?= date('Y-m-d') ?></p>
</div></div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
