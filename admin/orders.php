<?php
require_once __DIR__ . '/_layout.php';
if(!module_enabled('shop')){ header('Location: /admin/index.php'); exit; }
$msg=''; $err='';
if($_SERVER['REQUEST_METHOD']==='POST' && csrf_check($_POST['csrf']??'')){
  $action=$_POST['action']??'';
  try{
    if($action==='status'){ $st=db()->prepare("UPDATE orders SET status=? WHERE id=?"); $st->execute([$_POST['status']??'pending',(int)$_POST['id']]); $msg='Estado actualizado.'; }
    if($action==='delete'){ $st=db()->prepare("DELETE FROM orders WHERE id=?"); $st->execute([(int)$_POST['id']]); $msg='Pedido eliminado.'; }
  }catch(Throwable $e){ $err='Error al procesar.'; }
}
$rows=[]; try{$rows=db()->query("SELECT * FROM orders ORDER BY id DESC LIMIT 100")->fetchAll();}catch(Throwable $e){}
admin_header('Pedidos','orders');
?>
<h1 style="font-family:Cinzel,serif;margin-top:0">Pedidos</h1>
<?php if($msg): ?><div class="notice ok"><?= e($msg) ?></div><?php endif; ?><?php if($err): ?><div class="notice err"><?= e($err) ?></div><?php endif; ?>
<div class="card form-wrap admin-table-wrap"><table class="table">
<tr><th>ID</th><th>Cliente</th><th>Contacto</th><th>Total</th><th>Estado</th><th>Fecha</th><th>Acciones</th></tr>
<?php foreach($rows as $r): ?>
<tr>
  <td>#<?= (int)$r['id'] ?></td>
  <td><?= e($r['customer_name']) ?><br><small class="muted"><?= e($r['customer_country']) ?></small></td>
  <td><?= e($r['customer_email']) ?><br><small class="muted"><?= e($r['customer_phone']) ?></small></td>
  <td><?= number_format((float)$r['total'],2) ?> €</td>
  <td><span class="badge-status s-<?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
  <td><?= e($r['created_at']) ?></td>
  <td>
    <form method="post" style="display:flex;gap:.4rem;flex-wrap:wrap">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
      <select name="status" style="width:auto;padding:.35rem .5rem"><?php foreach(['pending','paid','shipped','completed','cancelled'] as $s): ?><option value="<?= $s ?>" <?= $r['status']===$s?'selected':'' ?>><?= $s ?></option><?php endforeach; ?></select>
      <button class="btn btn-ghost" name="action" value="status" style="padding:.35rem .6rem">Guardar</button>
      <button class="btn btn-ghost" name="action" value="delete" style="padding:.35rem .6rem;color:#ffb4b4" onclick="return confirm('¿Eliminar pedido?')">Eliminar</button>
    </form>
  </td>
</tr>
<?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="7" class="muted">No hay pedidos.</td></tr><?php endif; ?>
</table></div>
<?php admin_footer(); ?>
