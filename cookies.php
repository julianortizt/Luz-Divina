<?php
$pageTitle = 'Política de Cookies | Luz Divina';
$pageDesc = 'Política de Cookies de Luz Divina Consultas Espirituales.';
require_once __DIR__ . '/includes/header.php';
$lang = current_lang();
$config = require __DIR__ . '/config.php';
?>
<section class="page-hero"><div class="container"><span class="badge"><?= e(c('legal_badge')) ?></span><h1><?= e(c('cookies_title')) ?></h1><p><?= e(c('cookies_lead')) ?></p></div></section>
<section class="section"><div class="container"><div class="card form-wrap" style="max-width:900px;margin:0 auto">
<?= content_blocks_html('cookies_body') ?>
<p class="muted" style="margin-top:1.5rem">Última actualización: <?= date('Y-m-d') ?></p>
</div></div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
