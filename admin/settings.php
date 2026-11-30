<?php
require_once __DIR__ . '/_layout.php';
$configFile = __DIR__ . '/../config.php';
$config = require $configFile;
$msg=''; $err='';
$moduleDefs = [
  'services'=>'Módulo Servicios','shop'=>'Módulo Tienda','booking_whatsapp'=>'Reservas por WhatsApp','booking_form'=>'Formulario de reservas','about'=>'Módulo Nosotros','contact'=>'Módulo Contacto','chat'=>'Asistente IA',
  'home_services'=>'Inicio: sección Servicios','home_shop'=>'Inicio: sección Tienda','home_about'=>'Inicio: sección Nosotros','home_testimonials'=>'Inicio: sección Testimonios','home_faq'=>'Inicio: sección FAQ','home_contact'=>'Inicio: bloque Contacto'
];
$allLangs = $config['supported_langs'] ?? ['es','en','pt','fr','it'];
$allowedFonts = ['Manrope','Lora','Merriweather','Poppins','Montserrat','Cinzel','Playfair Display'];
if($_SERVER['REQUEST_METHOD']==='POST' && csrf_check($_POST['csrf'] ?? '')){
  $config['app_name'] = trim($_POST['app_name'] ?? $config['app_name']);
  $config['whatsapp_number'] = preg_replace('/\D+/','', (string)($_POST['whatsapp_number'] ?? $config['whatsapp_number']));
  $config['whatsapp_message'] = trim($_POST['whatsapp_message'] ?? $config['whatsapp_message']);
  $config['groq_api_key'] = trim($_POST['groq_api_key'] ?? ($config['groq_api_key'] ?? ''));
  $config['groq_model'] = trim($_POST['groq_model'] ?? ($config['groq_model'] ?? 'llama-3.3-70b-versatile'));

  $enabledLangs = $_POST['enabled_langs'] ?? ['es'];
  $enabledLangs = array_values(array_intersect($allLangs, is_array($enabledLangs) ? $enabledLangs : ['es']));
  if(!in_array('es',$enabledLangs,true)) $enabledLangs[]='es';
  $config['enabled_langs'] = $enabledLangs;
  $config['default_lang'] = 'es';

  $config['theme_mode'] = in_array($_POST['theme_mode'] ?? 'celestial', ['celestial','image'], true) ? $_POST['theme_mode'] : 'celestial';
  $hex = fn($v,$d)=>preg_match('/^#[0-9a-fA-F]{6}$/', $v ?? '') ? $v : $d;
  $config['theme_bar'] = $hex($_POST['theme_bar'] ?? '', $config['theme_bar'] ?? '#2a1b45');
  $config['theme_grad_from'] = $hex($_POST['theme_grad_from'] ?? '', $config['theme_grad_from'] ?? '#8fd3ff');
  $config['theme_grad_to'] = $hex($_POST['theme_grad_to'] ?? '', $config['theme_grad_to'] ?? '#2b184a');

  $config['font_body'] = in_array($_POST['font_body'] ?? '', $allowedFonts, true) ? $_POST['font_body'] : 'Manrope';
  $config['font_heading'] = in_array($_POST['font_heading'] ?? '', $allowedFonts, true) ? $_POST['font_heading'] : 'Cinzel';
  $config['text_align'] = in_array($_POST['text_align'] ?? '', ['left','center','justify'], true) ? $_POST['text_align'] : 'left';
  $config['text_bold'] = isset($_POST['text_bold']);

  $config['messenger_enabled'] = isset($_POST['messenger_enabled']);
  $config['messenger_page'] = trim($_POST['messenger_page'] ?? '');
  foreach(['social_facebook','social_instagram','social_youtube','social_tiktok','social_x'] as $k){ $config[$k]=trim($_POST[$k] ?? ''); }

  $config['site_logo'] = trim($_POST['site_logo'] ?? ($config['site_logo'] ?? ''));
  if (!empty($_FILES['site_logo_file']['name']) && is_uploaded_file($_FILES['site_logo_file']['tmp_name'])) {
    $ext = strtolower(pathinfo($_FILES['site_logo_file']['name'], PATHINFO_EXTENSION));
    if (in_array($ext,['png','jpg','jpeg','webp','svg'],true)) {
      $dir = __DIR__ . '/../assets/img/uploads';
      if(!is_dir($dir)) mkdir($dir,0775,true);
      $fn = 'logo_'.time().'.'.$ext;
      if(move_uploaded_file($_FILES['site_logo_file']['tmp_name'], $dir.'/'.$fn)) $config['site_logo'] = '/assets/img/uploads/'.$fn;
    }
  }

  $config['cookie_notice_enabled'] = isset($_POST['cookie_notice_enabled']);
  $config['ga4_id'] = trim($_POST['ga4_id'] ?? ($config['ga4_id'] ?? ''));
  $config['meta_pixel_id'] = trim($_POST['meta_pixel_id'] ?? ($config['meta_pixel_id'] ?? ''));
  $config['hide_prices'] = isset($_POST['hide_prices']);
  $config['price_hidden_text'] = trim((string)($_POST['price_hidden_text'] ?? ''));
  if($config['price_hidden_text'] === '') $config['price_hidden_text'] = 'Consultar precio';

  $config['layout_builder'] = isset($_POST['layout_builder']);
  $config['layout_buttons_align'] = in_array($_POST['layout_buttons_align'] ?? '', ['left','center','right'], true) ? $_POST['layout_buttons_align'] : 'left';
  $config['layout_hero_image'] = in_array($_POST['layout_hero_image'] ?? '', ['left','right'], true) ? $_POST['layout_hero_image'] : 'right';
  $config['layout_about_image'] = in_array($_POST['layout_about_image'] ?? '', ['left','right'], true) ? $_POST['layout_about_image'] : 'left';
  $config['layout_service_images'] = in_array($_POST['layout_service_images'] ?? '', ['top','left'], true) ? $_POST['layout_service_images'] : 'top';

  $floatPositions = ['bottom-right','bottom-left','top-right','top-left'];
  $legacyPosition = $_POST['float_position'] ?? ($config['float_position'] ?? '');
  if(!in_array($legacyPosition, $floatPositions, true)){
    $legacySide = in_array($_POST['float_side'] ?? '', ['left','right'], true) ? $_POST['float_side'] : ($config['float_side'] ?? 'right');
    $legacyPosition = $legacySide === 'left' ? 'bottom-left' : 'bottom-right';
  }
  $config['float_position'] = $legacyPosition;
  foreach(['float_whatsapp_position','float_messenger_position','float_chat_position'] as $k){
    $position = $_POST[$k] ?? '';
    $config[$k] = in_array($position, $floatPositions, true) ? $position : $legacyPosition;
  }
  $config['float_side'] = str_ends_with($config['float_whatsapp_position'], 'left') ? 'left' : 'right';
  foreach(['float_whatsapp_order','float_messenger_order','float_chat_order'] as $k){ $v=(int)($_POST[$k] ?? 1); $config[$k]=max(1,min(6,$v)); }

  $config['modules'] = $config['modules'] ?? [];
  foreach($moduleDefs as $k=>$_){ $config['modules'][$k] = isset($_POST['modules'][$k]); }

  $export = "<?php\ndeclare(strict_types=1);\nreturn " . var_export($config, true) . ";\n";
  if(file_put_contents($configFile, $export)!==false) $msg='Ajustes guardados correctamente.'; else $err='No se pudo escribir config.php. Revisa permisos.';
  $config = require $configFile;
}
admin_header('Ajustes','settings');
?>
<h1 style="font-family:Cinzel,serif;margin-top:0">Ajustes</h1>
<?php if($msg): ?><div class="notice ok"><?= e($msg) ?></div><?php endif; ?>
<?php if($err): ?><div class="notice err"><?= e($err) ?></div><?php endif; ?>
<div class="card form-wrap">
  <form method="post" class="form-grid" enctype="multipart/form-data">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <div class="full"><label>Nombre del sitio</label><input name="app_name" value="<?= e($config['app_name']) ?>"></div>
    <div class="full"><label>Logo del sitio (URL o subir archivo)</label><input name="site_logo" value="<?= e($config['site_logo'] ?? '') ?>" placeholder="/assets/img/logo.png o https://..."><input type="file" name="site_logo_file" accept=".png,.jpg,.jpeg,.webp,.svg" style="margin-top:.5rem"><?php if(!empty($config['site_logo'])): ?><div style="margin-top:.5rem"><img src="<?= e($config['site_logo']) ?>" alt="Logo" style="max-height:56px;border-radius:8px;border:1px solid rgba(255,255,255,.15);padding:.25rem;background:rgba(255,255,255,.03)"></div><?php endif; ?></div>
    <div class="full"><label style="display:flex;gap:.5rem;align-items:center;font-weight:600"><input type="checkbox" name="cookie_notice_enabled" <?= !empty($config['cookie_notice_enabled'])?'checked':'' ?> style="width:auto"> Mostrar aviso de cookies/privacidad (recomendado España/UE)</label></div>
    <div><label>Google Analytics 4 ID</label><input name="ga4_id" value="<?= e($config['ga4_id'] ?? '') ?>" placeholder="G-XXXXXXXXXX"></div>
    <div><label>Meta Pixel ID</label><input name="meta_pixel_id" value="<?= e($config['meta_pixel_id'] ?? '') ?>" placeholder="1234567890"></div>

    <div class="full"><hr style="border:0;border-top:1px solid rgba(255,255,255,.1);margin:.5rem 0 1rem"><h3 style="margin:0 0 .5rem">Constructor visual (layout)</h3><p class="muted">Juega con la ubicación de botones e imágenes.</p></div>
    <div class="full"><label style="display:flex;gap:.5rem;align-items:center;font-weight:600"><input type="checkbox" name="layout_builder" <?= !empty($config['layout_builder'])?'checked':'' ?> style="width:auto"> Activar constructor visual</label></div>
    <div><label>Alineación de botones</label><select name="layout_buttons_align"><?php foreach(['left'=>'Izquierda','center'=>'Centro','right'=>'Derecha'] as $k=>$v): ?><option value="<?= $k ?>" <?= ($config['layout_buttons_align']??'left')===$k?'selected':'' ?>><?= $v ?></option><?php endforeach; ?></select></div>
    <div><label>Imagen Hero</label><select name="layout_hero_image"><?php foreach(['right'=>'Derecha','left'=>'Izquierda'] as $k=>$v): ?><option value="<?= $k ?>" <?= ($config['layout_hero_image']??'right')===$k?'selected':'' ?>><?= $v ?></option><?php endforeach; ?></select></div>
    <div><label>Imagen sección Nosotros</label><select name="layout_about_image"><?php foreach(['left'=>'Izquierda','right'=>'Derecha'] as $k=>$v): ?><option value="<?= $k ?>" <?= ($config['layout_about_image']??'left')===$k?'selected':'' ?>><?= $v ?></option><?php endforeach; ?></select></div>
    <div><label>Imágenes de servicio</label><select name="layout_service_images"><?php foreach(['top'=>'Arriba (galería)','left'=>'Lateral izquierda'] as $k=>$v): ?><option value="<?= $k ?>" <?= ($config['layout_service_images']??'top')===$k?'selected':'' ?>><?= $v ?></option><?php endforeach; ?></select></div>

    <div class="full"><hr style="border:0;border-top:1px solid rgba(255,255,255,.1);margin:.5rem 0 1rem"><h3 style="margin:0 0 .5rem">Botones flotantes</h3><p class="muted">Elige la esquina de cada botón. Los que comparten esquina se apilan automáticamente, uno encima de otro, sin superponerse.</p></div>
    <?php
      $floatPositions = ['bottom-right'=>'Abajo a la derecha','bottom-left'=>'Abajo a la izquierda','top-right'=>'Arriba a la derecha','top-left'=>'Arriba a la izquierda'];
      $legacyFloatPosition = $config['float_position'] ?? (($config['float_side'] ?? 'right') === 'left' ? 'bottom-left' : 'bottom-right');
      $floatButtonPositions = [
        'float_whatsapp_position' => ['label' => 'Ubicación WhatsApp', 'value' => $config['float_whatsapp_position'] ?? $legacyFloatPosition],
        'float_messenger_position' => ['label' => 'Ubicación Messenger', 'value' => $config['float_messenger_position'] ?? $legacyFloatPosition],
        'float_chat_position' => ['label' => 'Ubicación Chat IA', 'value' => $config['float_chat_position'] ?? $legacyFloatPosition],
      ];
    ?>
    <?php foreach($floatButtonPositions as $fieldName => $field): ?>
      <div><label><?= e($field['label']) ?></label><select name="<?= e($fieldName) ?>"><?php foreach($floatPositions as $k=>$v): ?><option value="<?= $k ?>" <?= $field['value']===$k?'selected':'' ?>><?= $v ?></option><?php endforeach; ?></select></div>
    <?php endforeach; ?>
    <div><label>Pila WhatsApp (1 = más cerca de la esquina)</label><input type="number" min="1" max="6" name="float_whatsapp_order" value="<?= e((string)($config['float_whatsapp_order']??1)) ?>"></div>
    <div><label>Pila Chat IA (1 = más cerca de la esquina)</label><input type="number" min="1" max="6" name="float_chat_order" value="<?= e((string)($config['float_chat_order']??2)) ?>"></div>
    <div><label>Pila Messenger (1 = más cerca de la esquina)</label><input type="number" min="1" max="6" name="float_messenger_order" value="<?= e((string)($config['float_messenger_order']??3)) ?>"></div>

    <div class="full"><hr style="border:0;border-top:1px solid rgba(255,255,255,.1);margin:.5rem 0 1rem"><h3 style="margin:0 0 .5rem">Tienda y precios</h3><p class="muted">Puedes ocultar los precios del catálogo y del carrito; en su lugar se mostrará el texto que escribas abajo.</p></div>
    <div style="display:flex;align-items:end"><label style="display:flex;gap:.5rem;align-items:center;font-weight:600"><input type="checkbox" name="hide_prices" <?= !empty($config['hide_prices'])?'checked':'' ?> style="width:auto"> Ocultar precios en el sitio</label></div>
    <div><label>Texto cuando el precio está oculto</label><input name="price_hidden_text" value="<?= e($config['price_hidden_text'] ?? 'Consultar precio') ?>" placeholder="Consultar precio"></div>

    <div><label>WhatsApp (solo dígitos, con país)</label><input name="whatsapp_number" value="<?= e($config['whatsapp_number']) ?>"></div>
    <div class="full"><label>Idiomas habilitados (Español siempre activo)</label>
      <div style="display:flex;flex-wrap:wrap;gap:.8rem;padding:.6rem 0">
        <?php $enabledLangs = $config['enabled_langs'] ?? ['es']; foreach($allLangs as $l): $isEs = $l==='es'; $checked = $isEs || in_array($l,$enabledLangs,true); ?>
          <label style="display:flex;gap:.4rem;align-items:center;font-weight:600"><input type="checkbox" name="enabled_langs[]" value="<?= e($l) ?>" <?= $checked?'checked':'' ?> <?= $isEs?'disabled':'' ?> style="width:auto"> <?= strtoupper(e($l)) ?><?= $isEs?' (base)':'' ?></label>
          <?php if($isEs): ?><input type="hidden" name="enabled_langs[]" value="es"><?php endif; ?>
        <?php endforeach; ?>
      </div>
      <small class="muted">Los idiomas deshabilitados no aparecerán en el selector del sitio.</small>
    </div>
    <div class="full"><label>Mensaje inicial WhatsApp</label><input name="whatsapp_message" value="<?= e($config['whatsapp_message']) ?>"></div>
    <div class="full"><label>Groq API Key (asistente IA)</label><input name="groq_api_key" value="<?= e($config['groq_api_key'] ?? '') ?>" placeholder="gsk_..."></div>
    <div><label>Modelo Groq</label><input name="groq_model" value="<?= e($config['groq_model'] ?? 'llama-3.3-70b-versatile') ?>" placeholder="llama-3.3-70b-versatile"></div>
    <div class="full"><label>Fondo del sitio</label><select name="theme_mode"><option value="celestial" <?= ($config['theme_mode'] ?? 'celestial')==='celestial'?'selected':'' ?>>Degradado (colores personalizados)</option><option value="image" <?= ($config['theme_mode'] ?? '')==='image'?'selected':'' ?>>Imagen de fondo (fondo celestial)</option></select></div>
    <div><label>Color barra/navegación</label><input type="color" name="theme_bar" value="<?= e($config['theme_bar'] ?? '#2a1b45') ?>" style="height:46px;padding:.3rem"></div>
    <div><label>Degradado desde</label><input type="color" name="theme_grad_from" value="<?= e($config['theme_grad_from'] ?? '#8fd3ff') ?>" style="height:46px;padding:.3rem"></div>
    <div><label>Degradado hasta</label><input type="color" name="theme_grad_to" value="<?= e($config['theme_grad_to'] ?? '#2b184a') ?>" style="height:46px;padding:.3rem"></div>

    <div class="full"><hr style="border:0;border-top:1px solid rgba(255,255,255,.1);margin:.5rem 0 1rem"><h3 style="margin:0 0 .5rem">Tipografía y formato de texto</h3></div>
    <div><label>Fuente del cuerpo</label><select name="font_body"><?php foreach($allowedFonts as $f): ?><option value="<?= e($f) ?>" <?= ($config['font_body']??'Manrope')===$f?'selected':'' ?>><?= e($f) ?></option><?php endforeach; ?></select></div>
    <div><label>Fuente de títulos</label><select name="font_heading"><?php foreach($allowedFonts as $f): ?><option value="<?= e($f) ?>" <?= ($config['font_heading']??'Cinzel')===$f?'selected':'' ?>><?= e($f) ?></option><?php endforeach; ?></select></div>
    <div><label>Alineación global</label><select name="text_align"><?php foreach(['left'=>'Izquierda','center'=>'Centrado','justify'=>'Justificado'] as $k=>$v): ?><option value="<?= $k ?>" <?= ($config['text_align']??'left')===$k?'selected':'' ?>><?= $v ?></option><?php endforeach; ?></select></div>
    <div style="display:flex;align-items:end"><label style="display:flex;gap:.5rem;align-items:center;font-weight:600"><input type="checkbox" name="text_bold" <?= !empty($config['text_bold'])?'checked':'' ?> style="width:auto"> Aplicar negrita global</label></div>

    <div class="full"><hr style="border:0;border-top:1px solid rgba(255,255,255,.1);margin:.5rem 0 1rem"><h3 style="margin:0 0 .5rem">Messenger y redes sociales</h3></div>
    <div style="display:flex;align-items:end"><label style="display:flex;gap:.5rem;align-items:center;font-weight:600"><input type="checkbox" name="messenger_enabled" <?= !empty($config['messenger_enabled'])?'checked':'' ?> style="width:auto"> Activar chat Messenger</label></div>
    <div><label>Messenger (usuario, ID o enlace)</label><input name="messenger_page" value="<?= e($config['messenger_page'] ?? '') ?>" placeholder="ej: luzdivina o https://m.me/luzdivina"></div>
    <?php if(!empty($config['messenger_enabled']) && trim((string)($config['messenger_page'] ?? '')) === '' && trim((string)($config['social_facebook'] ?? '')) === ''): ?>
      <div class="full"><p class="notice err" style="margin:0">El botón de Messenger ya se muestra en el sitio, pero aún no abre tu chat. Escribe el usuario de tu página (ej. <code>luzdivina</code>) o un enlace como <code>https://m.me/luzdivina</code>.</p></div>
    <?php endif; ?>
    <div class="full"><label>Facebook URL</label><input name="social_facebook" value="<?= e($config['social_facebook'] ?? '') ?>" placeholder="https://facebook.com/..."></div>
    <div class="full"><label>Instagram URL</label><input name="social_instagram" value="<?= e($config['social_instagram'] ?? '') ?>" placeholder="https://instagram.com/..."></div>
    <div class="full"><label>YouTube / Canal URL</label><input name="social_youtube" value="<?= e($config['social_youtube'] ?? '') ?>" placeholder="https://youtube.com/@..."></div>
    <div><label>TikTok URL</label><input name="social_tiktok" value="<?= e($config['social_tiktok'] ?? '') ?>"></div>
    <div><label>X/Twitter URL</label><input name="social_x" value="<?= e($config['social_x'] ?? '') ?>"></div>

    <div class="full"><hr style="border:0;border-top:1px solid rgba(255,255,255,.1);margin:.5rem 0 1rem"><h3 style="margin:0 0 .5rem">Módulos visibles en frontend</h3><p class="muted" style="margin-bottom:.5rem">Marca los módulos/secciones que quieres mostrar.</p></div>
    <?php foreach($moduleDefs as $k=>$label): $checked = !isset($config['modules'][$k]) || !empty($config['modules'][$k]); ?>
      <div class="full" style="padding:.35rem 0"><label style="display:flex;gap:.6rem;align-items:center;font-weight:600"><input type="checkbox" name="modules[<?= e($k) ?>]" <?= $checked?'checked':'' ?> style="width:auto"> <?= e($label) ?></label></div>
    <?php endforeach; ?>
    <div class="full"><button class="btn btn-primary" type="submit">Guardar ajustes</button></div>
  </form>
  <p class="muted" style="margin-top:1rem;font-size:.9rem">En hosting compartido Hostinger, configura BD y credenciales en <code>config.php</code> o mediante el instalador. La API key se guarda en servidor.</p>
</div>
<?php admin_footer(); ?>
