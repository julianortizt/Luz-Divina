<?php
$pageTitle = 'Aviso Legal | Luz Divina';
$pageDesc = 'Aviso Legal de Luz Divina Consultas Espirituales.';
require_once __DIR__ . '/includes/header.php';
$lang = current_lang();
$config = require __DIR__ . '/config.php';
?>
<section class="page-hero"><div class="container"><span class="badge"><?= e(c('legal_badge')) ?></span><h1><?= e(c('aviso_title')) ?></h1><p><?= e(c('aviso_lead')) ?></p></div></section>
<section class="section"><div class="container"><div class="card form-wrap" style="max-width:900px;margin:0 auto">
<?= content_blocks_html('aviso_body') ?>
<p class="muted" style="margin-top:1.5rem">Última actualización: <?= date('Y-m-d') ?></p>
</div></div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
