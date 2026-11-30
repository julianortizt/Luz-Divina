<?php
require_once __DIR__ . '/_layout.php';

$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf'] ?? '')) {
        $err = 'Sesión inválida. Recarga la página.';
    } else {
        $values = is_array($_POST['content'] ?? null) ? $_POST['content'] : [];
        $schema = content_schema();
        $uploadDir = dirname(__DIR__) . '/assets/img/uploads';
        $allowedExt = ['png', 'jpg', 'jpeg', 'webp', 'gif', 'svg', 'avif'];

        foreach ($schema as $fields) {
            foreach ($fields as $field) {
                $key = $field['key'];
                if ($field['type'] === 'image') {
                    $fileError = $_FILES['content_file']['error'][$key] ?? UPLOAD_ERR_NO_FILE;
                    $fileName = (string)($_FILES['content_file']['name'][$key] ?? '');
                    if ($fileError === UPLOAD_ERR_OK && $fileName !== '') {
                        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                        if (!in_array($ext, $allowedExt, true)) {
                            $err = 'Formato de imagen no permitido: ' . e($ext);
                            continue;
                        }
                        if (!is_dir($uploadDir) && !@mkdir($uploadDir, 0775, true) && !is_dir($uploadDir)) {
                            $err = 'No se pudo crear la carpeta de imágenes.';
                            continue;
                        }
                        $safeKey = preg_replace('/[^a-z0-9_]+/i', '_', $key);
                        $newName = 'content_' . $safeKey . '_' . time() . '.' . $ext;
                        if (move_uploaded_file($_FILES['content_file']['tmp_name'][$key], $uploadDir . '/' . $newName)) {
                            $values[$key] = '/assets/img/uploads/' . $newName;
                        } else {
                            $err = 'No se pudo subir la imagen de ' . $field['label'] . '.';
                        }
                    }
                }
                if (!isset($values[$key]) || !is_scalar($values[$key])) {
                    $values[$key] = '';
                } elseif ($field['type'] !== 'textarea') {
                    $values[$key] = trim((string)$values[$key]);
                }
            }
        }

        if ($err === '') {
            if (content_save($values)) {
                $msg = 'Contenido guardado correctamente.';
            } else {
                $err = 'No se pudo guardar. Revisa permisos de la carpeta data/.';
            }
        }
    }
}

admin_header('Contenido', 'content');
?>
<div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap">
  <div>
    <h1 style="font-family:Cinzel,serif;margin:0">Contenido del sitio</h1>
    <p class="muted" style="margin:.35rem 0 0">Edita textos e imágenes de todas las secciones y páginas.</p>
  </div>
  <a class="btn btn-ghost" href="/index.php" target="_blank">Ver sitio</a>
</div>

<?php if ($msg): ?><div class="notice ok" style="margin-top:1rem"><?= e($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="notice err" style="margin-top:1rem"><?= e($err) ?></div><?php endif; ?>

<form method="post" enctype="multipart/form-data" style="margin-top:1.5rem">
  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

  <?php foreach (content_schema() as $group => $fields): ?>
    <div class="card form-wrap" style="margin-bottom:1.25rem">
      <h2 style="font-family:Cinzel,serif;margin:0 0 1rem;font-size:1.45rem"><?= e($group) ?></h2>
      <div class="form-grid">
        <?php foreach ($fields as $field): $key = $field['key']; $value = content_value($key); ?>
          <div class="<?= $field['type'] === 'textarea' ? 'full' : '' ?>">
            <label for="field-<?= e($key) ?>"><?= e($field['label']) ?></label>
            <?php if ($field['type'] === 'textarea'): ?>
              <textarea id="field-<?= e($key) ?>" name="content[<?= e($key) ?>]" rows="4"><?= e($value) ?></textarea>
            <?php else: ?>
              <input id="field-<?= e($key) ?>" name="content[<?= e($key) ?>]" value="<?= e($value) ?>" <?= $field['type'] === 'image' ? 'placeholder="/assets/img/... o https://..."' : '' ?>>
            <?php endif; ?>
            <?php if ($field['type'] === 'image'): ?>
              <input type="file" name="content_file[<?= e($key) ?>]" accept=".png,.jpg,.jpeg,.webp,.gif,.svg,.avif" style="margin-top:.5rem">
              <?php if ($value !== ''): ?>
                <div style="margin-top:.5rem"><img src="<?= e($value) ?>" alt="<?= e($field['label']) ?>" style="max-height:90px;max-width:100%;border-radius:10px;border:1px solid rgba(255,255,255,.15);padding:.2rem;background:rgba(255,255,255,.03)"></div>
              <?php endif; ?>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endforeach; ?>

  <div class="card form-wrap" style="position:sticky;bottom:1rem;z-index:5;display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap">
    <span class="muted">Los campos vacíos vuelven al valor por defecto.</span>
    <button class="btn btn-primary" type="submit">Guardar contenido</button>
  </div>
</form>
<?php admin_footer(); ?>
