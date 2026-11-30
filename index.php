<?php
$pageTitle = 'Luz Divina Consultas Espirituales | Lectura de Baraja Española';
$pageDesc = 'Lectura de baraja española, guía espiritual, productos y servicios sagrados con amor, luz y prosperidad.';
require_once __DIR__ . '/includes/bootstrap.php';

$schemaJsonLd = json_encode([
  ['@context'=>'https://schema.org','@type'=>'Service','name'=>'Lectura Espiritual de Baraja Espa?ola','provider'=>['@type'=>'Organization','name'=>'Luz Divina Consultas Espirituales'],'areaServed'=>['Espa?a','Latinoam?rica'],'serviceType'=>'Lectura de baraja espa?ola'],
  ['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>[
    ['@type'=>'Question','name'=>'?C?mo se realiza una lectura?','acceptedAnswer'=>['@type'=>'Answer','text'=>'La lectura se realiza con enfoque espiritual y respeto, interpretando la baraja espa?ola para aportar claridad.']],
    ['@type'=>'Question','name'=>'?Puedo reservar por WhatsApp?','acceptedAnswer'=>['@type'=>'Answer','text'=>'S?, puedes reservar directamente por WhatsApp desde el bot?n o la p?gina de reservas.']],
    ['@type'=>'Question','name'=>'?Hacen env?os de productos?','acceptedAnswer'=>['@type'=>'Answer','text'=>'S?, se coordinan env?os y entregas seg?n disponibilidad y destino.']],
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
      <span class="badge">✦ <?= e(t('hero.badge')) ?></span>
      <h1><?= e(t('hero.title')) ?></h1>
      <p class="lead"><?= e(t('hero.subtitle')) ?></p>
      <div class="hero-actions">
        <?php if(module_enabled('booking_whatsapp')||module_enabled('booking_form')): ?><a class="btn btn-primary" href="/booking.php?lang=<?= e($lang) ?>"><?= e(t('hero.cta1')) ?></a><?php endif; ?>
        <?php if(module_enabled('shop')): ?><a class="btn btn-ghost" href="/shop.php?lang=<?= e($lang) ?>"><?= e(t('hero.cta2')) ?></a><?php endif; ?>
      </div>
      <div class="mini-badges">
        <span>✦ Baraja Española</span><span>☾ Guía Espiritual</span><span>♡ Amor y Prosperidad</span>
      </div>
      <div class="slogan-box">
        <p><?= e(t('slogan')) ?></p>
        <span class="sig">— Luz Divina Consultas Espirituales</span>
      </div>
    </div>
    <div class="hero-card reveal">
      <img src="https://images.unsplash.com/photo-1502134249126-9f3755a50d78?auto=format&fit=crop&w=1400&q=80" alt="Luz espiritual angelical">
      <div class="overlay">
        <div class="oracle-card">
          <span>Mensaje de luz</span>
          <p>La gracia divina ya está obrando en tu vida. Respira, confía y abre tu corazón a la claridad que mereces.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php if(module_enabled('services') && module_enabled('home_services')): ?>
<section class="section">
  <div class="container">
    <div class="section-head reveal">
      <div><span class="badge"><?= e(t('section.services')) ?></span><h2>Lecturas que iluminan el alma</h2></div>
      <p><?= e(t('services.lead')) ?></p>
    </div>
    <div class="grid-3">
      <?php foreach ($services as $s): $name=L($s,$lang,'name'); $desc=L($s,$lang,'desc'); $gallery=[
        'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1516589178581-6cd7833ae3b2?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1200&q=80',
      ]; ?>
      <article class="card reveal service-unified" style="grid-column:1/-1">
        <div class="grid-3 service-gallery" style="gap:0">
          <?php foreach($gallery as $img): ?><img class="cover" src="<?= e($img) ?>" alt="<?= e($name) ?>" style="height:220px;border-radius:0"><?php endforeach; ?>
        </div>
        <div class="card-body">
          <h3><?= e($name) ?></h3>
          <p><?= e($desc) ?></p>
          <div class="meta">? <?= (int)$s['duration_min'] ?> min ? Amor ? Prosperidad ? Prop?sito</div>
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
    <img class="reveal" src="https://images.unsplash.com/photo-1519681393784-d120267933ba?auto=format&fit=crop&w=1200&q=80" alt="Ambiente espiritual con velas">
    <div class="reveal">
      <span class="badge"><?= e(t('section.about')) ?></span>
      <h2>Una experiencia espiritual elegante y cercana</h2>
      <p class="lead"><?= e(t('about.lead')) ?></p>
      <p><?= e(t('about.body')) ?></p>
      <ul class="list-check">
        <li>Lectura de baraja española con enfoque espiritual y amoroso.</li>
        <li>Confidencialidad, respeto y acompañamiento personalizado.</li>
        <li>Productos y servicios para nutrir tu energía y propósito.</li>
      </ul>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if(module_enabled('shop') && module_enabled('home_shop')): ?>
<section class="section">
  <div class="container">
    <div class="section-head reveal">
      <div><span class="badge"><?= e(t('section.shop')) ?></span><h2>Tienda espiritual</h2></div>
      <p><?= e(t('shop.lead')) ?></p>
    </div>
    <div class="grid-3">
      <?php foreach ($products as $p): $name=L($p,$lang,'name'); $desc=L($p,$lang,'desc'); ?>
      <article class="card reveal">
        <img class="cover" src="<?= e($p['image'] ?: 'https://images.unsplash.com/photo-1570303345338-e1f0eddf4946?auto=format&fit=crop&w=1200&q=80') ?>" alt="<?= e($name) ?>">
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
    <div class="section-head reveal"><div><span class="badge"><?= e(t('section.testimonials')) ?></span><h2>Voces que sintieron la luz</h2></div></div>
    <div class="grid-3">
      <?php if(!empty($testimonials)): foreach($testimonials as $tm): ?>
        <div class="card testimonial reveal"><div class="stars"><?= str_repeat('?', max(1,min(5,(int)$tm['rating']))).str_repeat('?', 5-max(1,min(5,(int)$tm['rating']))) ?></div><p>"<?= e($tm['message']) ?>"</p><div class="who">? <?= e($tm['name']) ?></div></div>
      <?php endforeach; else: ?>
        <div class="card testimonial reveal"><div class="stars">?????</div><p>"La lectura fue incre?blemente clara y amorosa. Sent? paz y una gu?a real para mi momento."</p><div class="who">? Mar?a G.</div></div>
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
      <h2>Claridad para comenzar</h2>
      <div class="faq">
        <details open><summary><?= e(t('faq.q1')) ?></summary><p><?= e(t('faq.a1')) ?></p></details>
        <details><summary><?= e(t('faq.q2')) ?></summary><p><?= e(t('faq.a2')) ?></p></details>
        <details><summary><?= e(t('faq.q3')) ?></summary><p><?= e(t('faq.a3')) ?></p></details>
      </div>
    </div>
    <?php endif; ?>
    <?php if(module_enabled('contact') && module_enabled('home_contact')): ?>
    <div class="form-wrap reveal">
      <span class="badge"><?= e(t('section.contact')) ?></span>
      <h3 style="font-family:Cinzel,serif;font-size:1.8rem;margin:.8rem 0 1rem">¿Necesitas orientación</h3>
      <p class="muted">Escríbenos y te responderemos con cercanía y discreción. También puedes usar el botón de WhatsApp para una atención rápida.</p>
      <a class="btn btn-primary" href="/contact.phplang=<?= e($lang) ?>"><?= e(t('btn.send')) ?></a>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>