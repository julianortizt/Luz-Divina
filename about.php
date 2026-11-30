<?php
$pageTitle = 'Sobre Nosotros | Luz Divina Consultas Espirituales';
require_once __DIR__ . '/includes/bootstrap.php';
$lang=current_lang(); if(!module_enabled('about')){ header('Location: /index.php?lang='.$lang); exit; }
require_once __DIR__ . '/includes/header.php'; ?>
<section class="page-hero"><div class="container"><span class="badge"><?= e(c('about_page_badge')) ?></span><h1><?= e(c('about_page_title')) ?></h1><p><?= e(c('about_page_lead')) ?></p></div></section>
<section class="section"><div class="container split">
  <img class="reveal" src="<?= e(c('about_page_image')) ?>" alt="Luz espiritual en la naturaleza">
  <div class="reveal">
    <h2><?= e(c('about_page_heading')) ?></h2>
    <p><?= e(c('about_page_body1')) ?></p>
    <p><?= e(c('about_page_body2')) ?></p>
    <div class="slogan-box"><p><?= nl2br(e(c('home_slogan'))) ?></p></div>
  </div>
</div></section>
<section class="section section-alt"><div class="container grid-3">
  <div class="card feature reveal"><div class="icon-circle">♡</div><h3><?= e(c('about_feature_1_title')) ?></h3><p><?= e(c('about_feature_1_text')) ?></p></div>
  <div class="card feature reveal"><div class="icon-circle">✦</div><h3><?= e(c('about_feature_2_title')) ?></h3><p><?= e(c('about_feature_2_text')) ?></p></div>
  <div class="card feature reveal"><div class="icon-circle">☀</div><h3><?= e(c('about_feature_3_title')) ?></h3><p><?= e(c('about_feature_3_text')) ?></p></div>
</div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
