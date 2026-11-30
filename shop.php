<?php
$pageTitle = 'Tienda | Luz Divina Consultas Espirituales';
require_once __DIR__ . '/includes/bootstrap.php';
$lang=current_lang(); if(!module_enabled('shop')){ header('Location: /index.php?lang='.$lang); exit; }
$lang=current_lang(); function L($arr,$lang,$key){ $k=$key.'_'.$lang; return $arr[$k] ?: ($arr[$key.'_es'] ?? ''); }
$q=trim($_GET['q'] ?? ''); $cat=(int)($_GET['cat'] ?? 0);
$products=[]; $categories=[];
try{
  $categories=db()->query("SELECT * FROM categories WHERE type='product' ORDER BY name_es")->fetchAll();
  $sql="SELECT p.*, c.name_{$lang} AS cat_name FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.active=1";
  $params=[];
  if($q!==''){ $sql.=" AND (p.name_{$lang} LIKE ? OR p.desc_{$lang} LIKE ? OR p.name_es LIKE ?)"; $params[]="%$q%"; $params[]="%$q%"; $params[]="%$q%"; }
  if($cat>0){ $sql.=" AND p.category_id=?"; $params[]=$cat; }
  $sql.=" ORDER BY p.id DESC";
  $st=db()->prepare($sql); $st->execute($params); $products=$st->fetchAll();
}catch(Throwable $e){}
require_once __DIR__ . '/includes/header.php'; ?>
<section class="page-hero"><div class="container"><span class="badge"><?= e(t('section.shop')) ?></span><h1><?= e(t('section.shop')) ?></h1><p><?= e(t('shop.lead')) ?></p></div></section>
<section class="section"><div class="container">
  <form class="shop-toolbar" method="get">
    <input type="hidden" name="lang" value="<?= e($lang) ?>">
    <input type="text" name="q" value="<?= e($q) ?>" placeholder="Buscar...">
    <select name="cat"><option value="0">Todas las categorías</option><?php foreach($categories as $c): ?><option value="<?= (int)$c['id'] ?>" <?= $cat===(int)$c['id']?'selected':'' ?>><?= e($c['name_'.$lang] ?? $c['name_es']) ?></option><?php endforeach; ?></select>
    <button class="btn btn-primary" type="submit">Filtrar</button>
  </form>
  <div class="grid-3">
    <?php foreach($products as $p): $name=L($p,$lang,'name'); $desc=L($p,$lang,'desc'); ?><article class="card reveal">
      <img class="cover" src="<?= e($p['image']) ?>" alt="<?= e($name) ?>">
      <div class="card-body">
        <div class="meta"><?= e($p['cat_name'] ?? '') ?></div>
        <h3><?= e($name) ?></h3>
        <p><?= e($desc) ?></p>
        <div class="meta">Stock: <?= (int)$p['stock'] ?></div>
        <div class="price"><?= number_format((float)$p['price'],2) ?> €</div>
        <button class="btn btn-primary" data-add-cart data-type="product" data-id="<?= (int)$p['id'] ?>" data-name="<?= e($name) ?>" data-price="<?= e($p['price']) ?>" data-image="<?= e($p['image']) ?>"><?= e(t('btn.add_cart')) ?></button>
      </div>
    </article>
    <?php endforeach; ?><?php if(!$products): ?><p class="muted">No se encontraron productos.</p><?php endif; ?></div>
</div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
