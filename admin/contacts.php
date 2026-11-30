<?php
require_once __DIR__ . '/_layout.php';
if(!module_enabled('contact')){ header('Location: /admin/index.php'); exit; }
$msg=''; $err='';
if($_SERVER['REQUEST_METHOD']==='POST' && csrf_check($_POST['csrf']??'')){
  if(($_POST['action']??'')==='delete'){ try{ db()->prepare("DELETE FROM contacts WHERE id=?")->execute([(int)$_POST['id']]); $msg='Contacto eliminado.'; }catch(Throwable $e){ $err='Error.'; } }
}
$rows=[]; try{$rows=db()->query("SELECT * FROM contacts ORDER BY id DESC LIMIT 100")->fetchAll();}catch(Throwable $e){}
admin_header('Contactos','contacts');
?>
<h1 style="font-family:Cinzel,serif;margin-top:0">Contactos</h1>
<?php if($msg): ?><div class="notice ok"><?= e($msg) ?></div><?php endif; ?>
<div class="card form-wrap admin-table-wrap"><table class="table">
<tr><th>ID</th><th>Nombre</th><th>Email</th><th>Mensaje</th><th>Fecha</th><th></th></tr>
<?php foreach($rows as $r): ?><tr>
  <td><?= (int)$r['id'] ?></td><td><?= e($r['name']) ?><br><small class="muted"><?= e($r['phone']) ?></small></td><td><?= e($r['email']) ?></td>
  <td><strong><?= e($r['subject']) ?></strong><br><small class="muted"><?= e(mb_strimwidth((string)$r['message'],0,120,'…')) ?></small></td>
  <td><?= e($r['created_at']) ?></td>
  <td><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn btn-ghost" style="padding:.3rem .5rem;color:#ffb4b4" onclick="return confirm('¿Eliminar?')">Eliminar</button></form></td>
</tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="6" class="muted">No hay contactos.</td></tr><?php endif; ?>
</table></div>
<?php admin_footer(); ?>
