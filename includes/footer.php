<?php $config = require __DIR__ . '/../config.php'; $lang = current_lang(); $wa = preg_replace('/\D+/', '', $config['whatsapp_number']); $waMsg = urlencode($config['whatsapp_message']); ?>
</main>
<footer class="site-footer">
  <div class="container footer-grid">
    <div>
      <div class="brand footer-brand"><?php if(!empty($config['site_logo'])): ?><img src="<?= e($config['site_logo']) ?>" alt="<?= e($config['app_name'] ?? 'Luz Divina') ?>" class="brand-logo"><?php else: ?><span class="brand-mark">✦</span><?php endif; ?><div><strong><?= e($config['app_name'] ?? 'Luz Divina') ?></strong><small>Consultas Espirituales</small></div></div>
      <p><?= e(c('footer_tagline')) ?></p>
      <p class="slogan-footer"><?= e(c('footer_slogan')) ?></p>
    </div>
    <div>
      <h4><?= e(t('nav.services')) ?></h4>
      <?php if(module_enabled('services')): ?><a href="/services.php?lang=<?= e($lang) ?>"><?= e(t('nav.services')) ?></a><?php endif; ?>
      <?php if(module_enabled('booking_whatsapp')||module_enabled('booking_form')): ?><a href="/booking.php?lang=<?= e($lang) ?>"><?= e(t('nav.booking')) ?></a><?php endif; ?>
      <?php if(module_enabled('shop')): ?><a href="/shop.php?lang=<?= e($lang) ?>"><?= e(t('nav.shop')) ?></a><?php endif; ?>
    </div>
    <div>
      <h4><?= e(t('section.contact')) ?></h4>
      <?php if(module_enabled('contact')): ?><a href="/contact.php?lang=<?= e($lang) ?>"><?= e(t('nav.contact')) ?></a><?php endif; ?>
      <a href="https://wa.me/<?= e($wa) ?>?text=<?= $waMsg ?>" target="_blank" rel="noopener">WhatsApp</a>
      <?php foreach(['social_facebook'=>'Facebook','social_instagram'=>'Instagram','social_youtube'=>'YouTube','social_tiktok'=>'TikTok','social_x'=>'X'] as $k=>$label): if(!empty($config[$k])): ?>
        <a href="<?= e($config[$k]) ?>" target="_blank" rel="noopener"><?= $label ?></a>
      <?php endif; endforeach; ?>
      <a href="/aviso-legal.php?lang=<?= e($lang) ?>">Aviso legal</a>
      <a href="/privacidad.php?lang=<?= e($lang) ?>">Privacidad</a>
      <a href="/cookies.php?lang=<?= e($lang) ?>">Cookies</a>
      <a href="/admin/login.php">Admin</a>
    </div>
  </div>
  <div class="container footer-bottom">© <?= date('Y') ?> <?= e($config['app_name']) ?>. <?= e(t('footer.rights')) ?></div>
</footer>

<?php if(!empty($config['cookie_notice_enabled'])): ?>
<div class="cookie-banner" id="cookieBanner"><div class="container cookie-row"><p><?= e(c('cookie_text')) ?> <a href="/cookies.php?lang=<?= e($lang) ?>" style="color:var(--gold2)">Política de cookies</a> · <a href="/privacidad.php?lang=<?= e($lang) ?>" style="color:var(--gold2)">Privacidad</a></p><div style="display:flex;gap:.5rem;flex-wrap:wrap"><button class="btn btn-ghost" id="cookieReject">Solo esenciales</button><button class="btn btn-primary" id="cookieAccept">Aceptar</button></div></div></div>
<script>(function(){var b=document.getElementById('cookieBanner');if(!b)return; var c=localStorage.getItem('cookie_consent')||localStorage.getItem('cookie_ok'); if(c){if(c==='1')c='all'; localStorage.setItem('cookie_consent',c); b.remove(); if(c==='all')window.__loadAnalytics&&window.__loadAnalytics(); return;} document.getElementById('cookieAccept').onclick=function(){localStorage.setItem('cookie_consent','all');b.remove();window.__loadAnalytics&&window.__loadAnalytics();}; document.getElementById('cookieReject').onclick=function(){localStorage.setItem('cookie_consent','essential');b.remove();};})();</script>
<?php endif; ?>

<?php
$floatPositions = ['bottom-right','bottom-left','top-right','top-left'];
$legacyFloatPosition = (string)($config['float_position'] ?? '');
if (!in_array($legacyFloatPosition, $floatPositions, true)) {
  $legacyFloatPosition = (($config['float_side'] ?? 'right') === 'left') ? 'bottom-left' : 'bottom-right';
}
$floatPosition = function(string $button) use ($config,$floatPositions,$legacyFloatPosition){
  $value = (string)($config['float_' . $button . '_position'] ?? '');
  return in_array($value, $floatPositions, true) ? $value : $legacyFloatPosition;
};
$floatSide = fn(string $button): string => str_ends_with($floatPosition($button), 'left') ? 'left' : 'right';
$floatVertical = fn(string $button): string => str_starts_with($floatPosition($button), 'top') ? 'top' : 'bottom';
$orders = [
  'whatsapp' => max(1,min(6,(int)($config['float_whatsapp_order'] ?? 1))),
  'chat' => max(1,min(6,(int)($config['float_chat_order'] ?? 2))),
  'messenger' => max(1,min(6,(int)($config['float_messenger_order'] ?? 3))),
];

$messengerEnabled = !empty($config['messenger_enabled']);
$messengerRaw = trim((string)($config['messenger_page'] ?? ''));
$messengerUrl = '';
if ($messengerEnabled) {
  if ($messengerRaw !== '') {
    if (preg_match('~^https?://~i', $messengerRaw)) {
      if (preg_match('~[?&]id=(\d+)~', $messengerRaw, $m)) {
        $messengerUrl = 'https://m.me/' . $m[1];
      } else {
        $messengerUrl = $messengerRaw;
      }
    } elseif (preg_match('~^(?:www\.)?m\.me/(.+)$~i', $messengerRaw, $m)) {
      $mp = preg_replace('/[^a-zA-Z0-9.\-_]/', '', $m[1]);
      if ($mp !== '') $messengerUrl = 'https://m.me/' . $mp;
    } else {
      $mp = preg_replace('/[^a-zA-Z0-9.\-_]/', '', ltrim($messengerRaw, '@'));
      if ($mp !== '') $messengerUrl = 'https://m.me/' . $mp;
    }
  }
  if ($messengerUrl === '' && !empty($config['social_facebook'])) {
    $fb = trim((string)$config['social_facebook']);
    if (preg_match('~[?&]id=(\d+)~', $fb, $m)) {
      $messengerUrl = 'https://m.me/' . $m[1];
    } elseif (preg_match('~facebook\.com/([A-Za-z0-9._-]+)~i', $fb, $m)) {
      $handle = $m[1];
      if (!in_array(strtolower($handle), ['pages','profile.php','people','groups','watch','marketplace','share'], true)) {
        $messengerUrl = 'https://m.me/' . $handle;
      }
    } elseif (preg_match('~^https?://~i', $fb)) {
      $messengerUrl = $fb;
    }
  }
  // Si está activado pero aún no hay página configurada, mostramos el botón
  // igualmente para que el admin pueda verlo y completar el dato después.
  if ($messengerUrl === '') $messengerUrl = 'https://m.me/';
}
$showMessenger = $messengerEnabled;
$chatEnabled = module_enabled('chat');

// Agrupa los botones visibles por esquina y los apila sin solaparse.
$visibleButtons = ['whatsapp'];
if ($showMessenger) $visibleButtons[] = 'messenger';
if ($chatEnabled) $visibleButtons[] = 'chat';
$priority = ['whatsapp' => 0, 'messenger' => 1, 'chat' => 2];
$groups = [];
foreach ($visibleButtons as $button) {
  $groups[$floatPosition($button)][] = $button;
}
$slots = [];
foreach ($groups as $positionButtons) {
  usort($positionButtons, function(string $a, string $b) use ($orders, $priority): int {
    $cmp = $orders[$a] <=> $orders[$b];
    return $cmp !== 0 ? $cmp : ($priority[$a] <=> $priority[$b]);
  });
  foreach ($positionButtons as $index => $button) {
    $slots[$button] = $index;
  }
}
$fStyle = function(string $button) use ($floatSide,$floatVertical,$slots){
  $offset = 20 + (($slots[$button] ?? 0) * 72);
  $side = $floatSide($button);
  $vertical = $floatVertical($button);
  $opposite = $vertical === 'top' ? 'bottom' : 'top';
  return "style=\"$side:20px;$vertical:{$offset}px;$opposite:auto\"";
};
?>
<a class="wa-float float-<?= e($floatSide('whatsapp')) ?>" <?= $fStyle('whatsapp') ?> href="https://wa.me/<?= e($wa) ?>?text=<?= $waMsg ?>" target="_blank" rel="noopener" aria-label="WhatsApp">
  <svg viewBox="0 0 32 32" width="28" height="28" fill="currentColor" aria-hidden="true"><path d="M19.11 17.53c-.27-.14-1.6-.79-1.84-.88-.25-.09-.43-.14-.61.14-.18.27-.7.88-.86 1.06-.16.18-.32.2-.59.07-.27-.14-1.14-.42-2.17-1.34-.8-.71-1.34-1.59-1.5-1.86-.16-.27-.02-.42.12-.56.12-.12.27-.32.41-.48.14-.16.18-.27.27-.45.09-.18.05-.34-.02-.48-.07-.14-.61-1.47-.84-2.01-.22-.53-.45-.46-.61-.47l-.52-.01c-.18 0-.48.07-.73.34-.25.27-.96.94-.96 2.29 0 1.35.98 2.66 1.12 2.84.14.18 1.93 2.95 4.68 4.14.65.28 1.16.45 1.56.58.66.21 1.26.18 1.73.11.53-.08 1.6-.65 1.83-1.28.23-.63.23-1.17.16-1.28-.07-.11-.25-.18-.52-.32zM16.03 3C8.84 3 3 8.58 3 15.45c0 2.46.76 4.74 2.06 6.66L3.7 29l7.2-1.87a13.46 13.46 0 0 0 5.13 1c7.19 0 13.03-5.58 13.03-12.45C29.06 8.58 23.22 3 16.03 3zm0 22.52c-1.62 0-3.21-.42-4.6-1.22l-.33-.19-4.28 1.11 1.14-4.06-.22-.34a10.18 10.18 0 0 1-1.6-5.37c0-5.63 4.74-10.21 10.89-10.21 5.99 0 10.89 4.58 10.89 10.21 0 5.64-4.9 10.07-10.89 10.07z"/></svg>
</a>

<?php if($chatEnabled): ?>
<div class="chat-widget float-<?= e($floatSide('chat')) ?> pos-<?= e($floatVertical('chat')) ?>" id="chatWidget" <?= $fStyle('chat') ?>>
  <button class="chat-toggle" id="chatToggle" aria-label="Chat">✦</button>
  <div class="chat-panel" id="chatPanel" aria-hidden="true">
    <div class="chat-head"><strong><?= e(t('chat.title')) ?></strong><button id="chatClose">✕</button></div>
    <div class="chat-messages" id="chatMessages"><div class="msg bot"><?= e(t('chat.welcome')) ?></div></div>
    <form class="chat-form" id="chatForm">
      <input id="chatInput" type="text" placeholder="<?= e(t('chat.placeholder')) ?>" maxlength="600" required>
      <button type="submit"><?= e(t('chat.send')) ?></button>
    </form>
  </div>
</div>
<?php endif; ?>

<?php if($showMessenger): ?>
<a class="messenger-float float-<?= e($floatSide('messenger')) ?>" <?= $fStyle('messenger') ?> href="<?= e($messengerUrl) ?>" target="_blank" rel="noopener" aria-label="Messenger">
  <svg viewBox="0 0 24 24" width="28" height="28" fill="currentColor" aria-hidden="true"><path d="M12 2C6.477 2 2 6.145 2 11.258c0 2.91 1.453 5.506 3.727 7.21V22l3.405-1.869c.91.252 1.874.389 2.868.389 5.523 0 10-4.145 10-9.262C22 6.145 17.523 2 12 2zm.995 12.468l-2.548-2.718-4.973 2.718 5.47-5.807 2.611 2.718 4.91-2.718-5.47 5.807z"/></svg>
</a>
<?php endif; ?>

<script>window.APP_LANG="<?= e($lang) ?>";window.APP_HIDE_PRICES=<?= prices_hidden() ? 'true' : 'false' ?>;window.APP_PRICE_LABEL=<?= json_encode(hidden_price_text(), JSON_UNESCAPED_UNICODE) ?>;window.APP_I18N=<?php echo json_encode(load_lang($lang), JSON_UNESCAPED_UNICODE); ?>;</script>
<script>
window.__loadAnalytics=function(){
  if(window.__analyticsLoaded) return; window.__analyticsLoaded=true;
  <?php $ga=trim($config['ga4_id']??''); $px=trim($config['meta_pixel_id']??''); if($ga): ?>
  var s=document.createElement('script'); s.async=true; s.src='https://www.googletagmanager.com/gtag/js?id=<?= e($ga) ?>'; document.head.appendChild(s);
  window.dataLayer=window.dataLayer||[]; function gtag(){dataLayer.push(arguments);} window.gtag=gtag; gtag('js',new Date()); gtag('config','<?= e($ga) ?>');
  <?php endif; if($px): ?>
  !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js'); fbq('init','<?= e($px) ?>'); fbq('track','PageView');
  <?php endif; ?>
};
if(localStorage.getItem('cookie_consent')==='all') window.__loadAnalytics();
</script>
<script src="/assets/js/app.js"></script>
</body>
</html>
