<?php
$pageTitle = 'Sobre Nosotros | Luz Divina Consultas Espirituales';
require_once __DIR__ . '/includes/bootstrap.php';
$lang=current_lang(); if(!module_enabled('about')){ header('Location: /index.php?lang='.$lang); exit; } $lang=current_lang();
require_once __DIR__ . '/includes/header.php'; ?>
<section class="page-hero"><div class="container"><span class="badge"><?= e(t('section.about')) ?></span><h1><?= e(t('section.about')) ?></h1><p><?= e(t('about.lead')) ?></p></div></section>
<section class="section"><div class="container split">
  <img class="reveal" src="https://images.unsplash.com/photo-1469474968028-56623f02e42e?auto=format&fit=crop&w=1200&q=80" alt="Luz espiritual en la naturaleza">
  <div class="reveal">
    <h2>Fe, intuición y propósito</h2>
    <p><?= e(t('about.body')) ?></p>
    <p>Nuestro enfoque une la tradición simbólica de la baraja española con una mirada espiritual contemporánea, elegante y cercana. Cada encuentro busca abrir espacio a la claridad, la sanación y la abundancia que ya están disponibles para ti.</p>
    <div class="slogan-box"><p><?= e(t('slogan')) ?></p></div>
  </div>
</div></section>
<section class="section section-alt"><div class="container grid-3">
  <div class="card feature reveal"><div class="icon-circle">♡</div><h3>Amor</h3><p>Acompañamiento desde la empatía, la calma y el respeto por tu proceso personal.</p></div>
  <div class="card feature reveal"><div class="icon-circle">✦</div><h3>Luz</h3><p>Lecturas orientadas a iluminar decisiones, desbloquear caminos y recuperar confianza.</p></div>
  <div class="card feature reveal"><div class="icon-circle">☀</div><h3>Abundancia</h3><p>Una visión espiritual de prosperidad, propósito y manifestación consciente.</p></div>
</div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
