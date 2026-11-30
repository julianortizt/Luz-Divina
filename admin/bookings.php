<?php
require_once __DIR__ . '/_layout.php';
if(!module_enabled('booking_whatsapp') && !module_enabled('booking_form')){ header('Location: /admin/index.php'); exit; }
$msg=''; $err='';
if($_SERVER['REQUEST_METHOD']==='POST' && csrf_check($_POST['csrf']??'')){
  $action=$_POST['action']??'';
  try{
    if($action==='status'){ $st=db()->prepare("UPDATE bookings SET status=? WHERE id=?"); $st->execute([$_POST['status']??'new',(int)$_POST['id']]); $msg='Estado actualizado.'; }
    if($action==='delete'){ $st=db()->prepare("DELETE FROM bookings WHERE id=?"); $st->execute([(int)$_POST['id']]); $msg='Reserva eliminada.'; }
  }catch(Throwable $e){ $err='Error al procesar.'; }
}
$rows=[]; try{$rows=db()->query("SELECT b.*, s.name_es service_name FROM bookings b LEFT JOIN services s ON s.id=b.service_id ORDER BY b.id DESC LIMIT 100")->fetchAll();}catch(Throwable $e){}
admin_header('Reservas','bookings');
?>
<h1 style="font-family:Cinzel,serif;margin-top:0">Reservas</h1>
<?php if($msg): ?><div class="notice ok"><?= e($msg) ?></div><?php endif; ?><?php if($err): ?><div class="notice err"><?= e($err) ?></div><?php endif; ?>
<div class="card form-wrap admin-table-wrap"><table class="table">
<tr><th>ID</th><th>Cliente</th><th>Servicio</th><th>Fecha pref.</th><th>Estado</th><th>Acciones</th></tr>
<?php foreach($rows as $r): ?>
<tr>
  <td>#<?= (int)$r['id'] ?></td>
  <td><?= e($r['name']) ?><br><small class="muted"><?= e($r['email']) ?> <?= e($r['phone']) ?></small></td>
  <td><?= e($r['service_name'] ?? '-') ?><br><small class="muted"><?= e(mb_strimwidth((string)$r['message'],0,60,'…')) ?></small></td>
  <td><?= e($r['preferred_date'] ?: '-') ?></td>
  <td><span class="badge-status s-<?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
  <td>
    <form method="post" style="display:flex;gap:.4rem;flex-wrap:wrap">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
      <select name="status" style="width:auto;padding:.35rem .5rem"><?php foreach(['new','confirmed','completed','cancelled'] as $s): ?><option value="<?= $s ?>" <?= $r['status']===$s?'selected':'' ?>><?= $s ?></option><?php endforeach; ?></select>
      <button class="btn btn-ghost" name="action" value="status" style="padding:.35rem .6rem">Guardar</button>
      <button class="btn btn-ghost" name="action" value="delete" style="padding:.35rem .6rem;color:#ffb4b4" onclick="return confirm('¿Eliminar reserva?')">Eliminar</button>
    </form>
  </td>
</tr>
<?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="6" class="muted">No hay reservas.</td></tr><?php endif; ?>
</table></div>
<?php admin_footer(); ?>
