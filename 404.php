<?php
http_response_code(404);
$pageTitle = 'P?gina no encontrada | Luz Divina';
$pageDesc = 'La p?gina que buscas no existe o fue movida.';
require_once __DIR__ . '/includes/header.php';
$lang = current_lang();
?>
<section class="page-hero"><div class="container"><span class="badge">404</span><h1>P?gina no encontrada</h1><p>La luz te gu?a de regreso. La p?gina que buscas no existe o fue movida.</p></div></section>
<section class="section"><div class="container" style="text-align:center">
  <p class="lead">Puedes volver al inicio o explorar nuestros servicios.</p>
  <div class="hero-actions" style="justify-content:center;margin-top:1rem">
    <a class="btn btn-primary" href="/index.php?lang=<?= e($lang) ?>">Ir al inicio</a>
    <?php if(module_enabled('services')): ?><a class="btn btn-ghost" href="/services.php?lang=<?= e($lang) ?>">Ver servicios</a><?php endif; ?>
    <?php if(module_enabled('contact')): ?><a class="btn btn-ghost" href="/contact.php?lang=<?= e($lang) ?>">Contacto</a><?php endif; ?>
  </div>
</div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
