<?php
$pageTitle = 'Luz Divina Consultas Espirituales | Lectura de Baraja Española';
$pageDesc = 'Lectura de baraja española, guía espiritual, productos y servicios sagrados con amor, luz y prosperidad.';
require_once __DIR__ . '/includes/bootstrap.php';

$schemaJsonLd = json_encode([
  ['@context'=>'https://schema.org','@type'=>'Service','name'=>'Lectura Espiritual de Baraja Española','provider'=>['@type'=>'Organization','name'=>'Luz Divina Consultas Espirituales'],'areaServed'=>['España','Latinoamérica'],'serviceType'=>'Lectura de baraja española'],
  ['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>[
    ['@type'=>'Question','name'=>'¿Cómo se realiza una lectura?','acceptedAnswer'=>['@type'=>'Answer','text'=>'La lectura se realiza con enfoque espiritual y respeto, interpretando la baraja española para aportar claridad.']],
    ['@type'=>'Question','name'=>'¿Puedo reservar por WhatsApp?','acceptedAnswer'=>['@type'=>'Answer','text'=>'Sí, puedes reservar directamente por WhatsApp desde el botón o la página de reservas.']],
    ['@type'=>'Question','name'=>'¿Hacen envíos de productos?','acceptedAnswer'=>['@type'=>'Answer','text'=>'Sí, se coordinan envíos y entregas según disponibilidad y destino.']],
  ]]
], JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
require_once __DIR__ . '/includes/header.php';
$lang = current_lang();
function L($arr,$lang,$key){ $k=$key.'_'.$lang; return $arr[$k] ?: ($arr[$key.'_es'] ?? ''); }
$services=[]; $products=[]; $testimonials=[];
if(module_enabled('services') && module_enabled('home_services')){
  try { $services = db()->query("SELECT * FROM services WHERE active=1 ORDER BY id ASC LIMIT 3")->fetchAll(); } catch(Throwable $e){}
}
if(module_enabled('shop') && module_enabled('home_shop')){
  try { $products = db()->query("SELECT p.*, c.name_{$lang} AS cat_name FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.active=1 ORDER BY p.id DESC LIMIT 3")->fetchAll(); } catch(Throwable $e){}
}
if(module_enabled('home_testimonials')){
  try { $st=db()->prepare("SELECT * FROM testimonials WHERE active=1 AND (locale=? OR locale='es') ORDER BY id DESC LIMIT 6"); $st->execute([$lang]); $testimonials=$st->fetchAll(); } catch(Throwable $e){}
}
?>
<section class="hero">
  <div class="container hero-grid">
    <div class="reveal">
      <span class="badge">✦ <?= e(c('home_hero_badge')) ?></span>
      <h1><?= e(c('home_hero_title')) ?></h1>
      <p class="lead"><?= e(c('home_hero_subtitle')) ?></p>
      <div class="hero-actions">
        <?php if(module_enabled('booking_whatsapp')||module_enabled('booking_form')): ?><a class="btn btn-primary" href="/booking.php?lang=<?= e($lang) ?>"><?= e(c('home_hero_cta1')) ?></a><?php endif; ?>
        <?php if(module_enabled('shop')): ?><a class="btn btn-ghost" href="/shop.php?lang=<?= e($lang) ?>"><?= e(c('home_hero_cta2')) ?></a><?php endif; ?>
      </div>
      <div class="mini-badges">
        <span><?= e(c('home_hero_mini_1')) ?></span><span><?= e(c('home_hero_mini_2')) ?></span><span><?= e(c('home_hero_mini_3')) ?></span>
      </div>
      <div class="slogan-box">
        <p><?= nl2br(e(c('home_slogan'))) ?></p>
        <span class="sig"><?= e(c('home_hero_signature')) ?></span>
      </div>
    </div>
    <div class="hero-card reveal">
      <img src="<?= e(c('home_hero_image')) ?>" alt="Luz espiritual angelical">
      <div class="overlay">
        <div class="oracle-card">
          <span><?= e(c('home_hero_oracle_label')) ?></span>
          <p><?= nl2br(e(c('home_hero_oracle'))) ?></p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php if(module_enabled('services') && module_enabled('home_services')): ?>
<section class="section">
  <div class="container">
    <div class="section-head reveal">
      <div><span class="badge"><?= e(t('section.services')) ?></span><h2><?= e(c('home_services_title')) ?></h2></div>
      <p><?= e(c('home_services_lead')) ?></p>
    </div>
    <div class="grid-3">
      <?php foreach ($services as $s): $name=L($s,$lang,'name'); $desc=L($s,$lang,'desc'); $gallery=[
        c('home_services_image_1'),
        c('home_services_image_2'),
        c('home_services_image_3'),
      ]; ?>
      <article class="card reveal service-unified" style="grid-column:1/-1">
        <div class="grid-3 service-gallery" style="gap:0">
          <?php foreach($gallery as $img): ?><img class="cover" src="<?= e($img) ?>" alt="<?= e($name) ?>" style="height:220px;border-radius:0"><?php endforeach; ?>
        </div>
        <div class="card-body">
          <h3><?= e($name) ?></h3>
          <p><?= e($desc) ?></p>
          <div class="meta">◷ <?= (int)$s['duration_min'] ?> min · Amor · Prosperidad · Propósito</div>
          <div class="price"><?= number_format((float)$s['price'],2) ?> €</div>
          <div class="product-actions">
            <?php if(module_enabled('booking_whatsapp')||module_enabled('booking_form')): ?><a class="btn btn-primary" href="/booking.php?service=<?= (int)$s['id'] ?>&lang=<?= e($lang) ?>"><?= e(t('btn.book')) ?></a><?php endif; ?>
            <a class="btn btn-ghost" href="/services.php?lang=<?= e($lang) ?>"><?= e(t('btn.details')) ?></a>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if(module_enabled('about') && module_enabled('home_about')): ?>
<section class="section section-alt">
  <div class="container split">
    <img class="reveal" src="<?= e(c('home_about_image')) ?>" alt="Ambiente espiritual con velas">
    <div class="reveal">
      <span class="badge"><?= e(c('home_about_badge')) ?></span>
      <h2><?= e(c('home_about_title')) ?></h2>
      <p class="lead"><?= e(c('home_about_lead')) ?></p>
      <p><?= e(c('home_about_body')) ?></p>
      <ul class="list-check">
        <li><?= e(c('home_about_item_1')) ?></li>
        <li><?= e(c('home_about_item_2')) ?></li>
        <li><?= e(c('home_about_item_3')) ?></li>
      </ul>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if(module_enabled('shop') && module_enabled('home_shop')): ?>
<section class="section">
  <div class="container">
    <div class="section-head reveal">
      <div><span class="badge"><?= e(t('section.shop')) ?></span><h2><?= e(c('home_shop_title')) ?></h2></div>
      <p><?= e(c('home_shop_lead')) ?></p>
    </div>
    <div class="grid-3">
      <?php foreach ($products as $p): $name=L($p,$lang,'name'); $desc=L($p,$lang,'desc'); ?>
      <article class="card reveal">
        <img class="cover" src="<?= e($p['image'] ?: c('home_shop_fallback_image')) ?>" alt="<?= e($name) ?>">
        <div class="card-body">
          <div class="meta"><?= e($p['cat_name'] ?: 'Producto') ?></div>
          <h3><?= e($name) ?></h3>
          <p><?= e(mb_strimwidth($desc,0,110,'…')) ?></p>
          <div class="price"><?= number_format((float)$p['price'],2) ?> €</div>
          <div class="product-actions">
            <button class="btn btn-primary" data-add-cart data-type="product" data-id="<?= (int)$p['id'] ?>" data-name="<?= e($name) ?>" data-price="<?= e($p['price']) ?>" data-image="<?= e($p['image']) ?>"><?= e(t('btn.add_cart')) ?></button>
            <a class="btn btn-ghost" href="/shop.php?lang=<?= e($lang) ?>"><?= e(t('btn.details')) ?></a>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if(module_enabled('home_testimonials')): ?>
<section class="section section-alt">
  <div class="container">
    <div class="section-head reveal"><div><span class="badge"><?= e(t('section.testimonials')) ?></span><h2><?= e(c('home_testimonials_title')) ?></h2></div></div>
    <div class="grid-3">
      <?php if(!empty($testimonials)): foreach($testimonials as $tm): $rating = max(1, min(5, (int)$tm['rating'])); ?>
        <div class="card testimonial reveal"><div class="stars"><?= str_repeat('★', $rating) . str_repeat('☆', 5 - $rating) ?></div><p>"<?= e($tm['message']) ?>"</p><div class="who">— <?= e($tm['name']) ?></div></div>
      <?php endforeach; else: ?>
        <div class="card testimonial reveal"><div class="stars">★★★★★</div><p>"La lectura fue increíblemente clara y amorosa. Sentí paz y una guía real para mi momento."</p><div class="who">— María G.</div></div>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if(module_enabled('home_faq') || (module_enabled('contact') && module_enabled('home_contact'))): ?>
<section class="section">
  <div class="container grid-2">
    <?php if(module_enabled('home_faq')): ?>
    <div class="reveal">
      <span class="badge"><?= e(t('section.faq')) ?></span>
      <h2><?= e(c('home_faq_title')) ?></h2>
      <div class="faq">
        <details open><summary><?= e(c('home_faq_q1')) ?></summary><p><?= nl2br(e(c('home_faq_a1'))) ?></p></details>
        <details><summary><?= e(c('home_faq_q2')) ?></summary><p><?= nl2br(e(c('home_faq_a2'))) ?></p></details>
        <details><summary><?= e(c('home_faq_q3')) ?></summary><p><?= nl2br(e(c('home_faq_a3'))) ?></p></details>
      </div>
    </div>
    <?php endif; ?>
    <?php if(module_enabled('contact') && module_enabled('home_contact')): ?>
    <div class="form-wrap reveal">
      <span class="badge"><?= e(t('section.contact')) ?></span>
      <h3 style="font-family:Cinzel,serif;font-size:1.8rem;margin:.8rem 0 1rem"><?= e(c('home_contact_title')) ?></h3>
      <p class="muted"><?= nl2br(e(c('home_contact_text'))) ?></p>
      <a class="btn btn-primary" href="/contact.php?lang=<?= e($lang) ?>"><?= e(c('home_contact_button')) ?></a>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>