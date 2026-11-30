<?php
$pageTitle = 'Servicios | Luz Divina Consultas Espirituales';
require_once __DIR__ . '/includes/bootstrap.php';
$lang=current_lang(); if(!module_enabled('services')){ header('Location: /index.php?lang='.$lang); exit; }
function L($arr,$lang,$key){ $k=$key.'_'.$lang; return $arr[$k] ?: ($arr[$key.'_es'] ?? ''); }
$service=null; try{$service=db()->query("SELECT * FROM services WHERE active=1 ORDER BY id ASC LIMIT 1")->fetch();}catch(Throwable $e){}
$gallery = [
  'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1200&q=80',
  'https://images.unsplash.com/photo-1516589178581-6cd7833ae3b2?auto=format&fit=crop&w=1200&q=80',
  'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1200&q=80',
];
require_once __DIR__ . '/includes/header.php'; ?>
<section class="page-hero"><div class="container"><span class="badge"><?= e(t('section.services')) ?></span><h1><?= e(t('section.services')) ?></h1><p><?= e(t('services.lead')) ?></p></div></section>
<section class="section"><div class="container">
  <?php if($service): $name=L($service,$lang,'name'); $desc=L($service,$lang,'desc'); ?><div class="card reveal service-unified" style="overflow:hidden">
    <div class="grid-3 service-gallery" style="gap:0">
      <?php foreach($gallery as $img): ?><img class="cover" src="<?= e($img) ?>" alt="<?= e($name) ?>" style="height:280px;border-radius:0"><?php endforeach; ?></div>
    <div class="card-body" style="padding:2rem">
      <h2 style="margin-bottom:.5rem"><?= e($name) ?></h2>
      <p class="lead" style="max-width:none"><?= e($desc) ?></p>
      <p class="muted">Esta lectura integra orientacin en amor, prosperidad y propsito en una sola sesin espiritual personalizada.</p>
      <div class="meta"> <?= (int)$service['duration_min'] ?> min  Amor  Prosperidad  Propsito</div>
      <div class="price"><?= number_format((float)$service['price'],2) ?></div>
      <div class="product-actions">
        <a class="btn btn-primary" href="/booking.php?service=<?= (int)$service['id'] ?>&lang=<?= e($lang) ?>"><?= e(t('btn.book')) ?></a>
        <button class="btn btn-ghost" data-add-cart data-type="service" data-id="<?= (int)$service['id'] ?>" data-name="<?= e($name) ?>" data-price="<?= e($service['price']) ?>" data-image="<?= e($gallery[0]) ?>"><?= e(t('btn.add_cart')) ?></button>
      </div>
    </div>
  </div>
  <?php endif; ?></div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
