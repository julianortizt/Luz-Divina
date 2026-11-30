<?php
require_once __DIR__ . '/_layout.php';
$db=db(); $msg=''; $err='';
if($_SERVER['REQUEST_METHOD']==='POST' && csrf_check($_POST['csrf']??'')){
  $action=$_POST['action'] ?? '';
  try{
    if($action==='save'){
      $id=(int)($_POST['id']??0);
      $name=trim($_POST['name']??''); $locale=trim($_POST['locale']??'es'); $message=trim($_POST['message']??''); $rating=max(1,min(5,(int)($_POST['rating']??5))); $active=isset($_POST['active'])?1:0;
      if($name===''||$message==='') throw new Exception('Nombre y mensaje son requeridos.');
      if($id>0){ $st=$db->prepare("UPDATE testimonials SET name=?,locale=?,message=?,rating=?,active=? WHERE id=?"); $st->execute([$name,$locale,$message,$rating,$active,$id]); }
      else { $st=$db->prepare("INSERT INTO testimonials(name,locale,message,rating,active) VALUES(?,?,?,?,?)"); $st->execute([$name,$locale,$message,$rating,$active]); }
      $msg='Testimonio guardado.';
    } elseif($action==='delete'){
      $id=(int)($_POST['id']??0); $db->prepare("DELETE FROM testimonials WHERE id=?")->execute([$id]); $msg='Testimonio eliminado.';
    }
  }catch(Throwable $e){ $err=$e->getMessage(); }
}
$edit=null; if(isset($_GET['edit'])){ $st=$db->prepare("SELECT * FROM testimonials WHERE id=?"); $st->execute([(int)$_GET['edit']]); $edit=$st->fetch(); }
$rows=$db->query("SELECT * FROM testimonials ORDER BY id DESC")->fetchAll();
admin_header('Testimonios','testimonials');
?>
<h1 style="font-family:Cinzel,serif;margin-top:0">Testimonios</h1>
<?php if($msg): ?><div class="notice ok"><?= e($msg) ?></div><?php endif; ?><?php if($err): ?><div class="notice err"><?= e($err) ?></div><?php endif; ?>
<div class="grid-2">
  <div class="card form-wrap"><h3><?= $edit?'Editar':'Nuevo' ?> testimonio</h3>
    <form method="post" class="form-grid"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int)($edit['id']??0) ?>">
      <div class="full"><label>Nombre</label><input name="name" value="<?= e($edit['name']??'') ?>" required></div>
      <div><label>Idioma</label><select name="locale"><?php foreach(['es','en','pt','fr','it'] as $l): ?><option value="<?= $l ?>" <?= (($edit['locale']??'es')===$l)?'selected':'' ?>><?= strtoupper($l) ?></option><?php endforeach; ?></select></div>
      <div><label>Calificación</label><select name="rating"><?php for($i=5;$i>=1;$i--): ?><option value="<?= $i ?>" <?= ((int)($edit['rating']??5)===$i)?'selected':'' ?>><?= $i ?></option><?php endfor; ?></select></div>
      <div class="full"><label>Mensaje</label><textarea name="message" required><?= e($edit['message']??'') ?></textarea></div>
      <div class="full"><label style="display:flex;gap:.5rem;align-items:center"><input type="checkbox" name="active" <?= !isset($edit['active'])||$edit['active']?'checked':'' ?> style="width:auto"> Activo</label></div>
      <div class="full"><button class="btn btn-primary" type="submit">Guardar</button></div>
    </form>
  </div>
  <div class="card form-wrap admin-table-wrap"><h3>Listado</h3><table class="table"><tr><th>Nombre</th><th>Idioma</th><th>Rating</th><th></th></tr>
    <?php foreach($rows as $r): ?><tr><td><?= e($r['name']) ?></td><td><?= e(strtoupper($r['locale'])) ?></td><td><?= (int)$r['rating'] ?> ★</td><td style="white-space:nowrap"><a class="btn btn-ghost" href="?edit=<?= (int)$r['id'] ?>">Editar</a> <form method="post" style="display:inline" onsubmit="return confirm('¿Eliminar¿')"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn btn-ghost" type="submit">Eliminar</button></form></td></tr><?php endforeach; ?>
    <?php if(!$rows): ?><tr><td colspan="4" class="muted">Sin testimonios</td></tr><?php endif; ?>
  </table></div>
</div>
<?php admin_footer(); ?>
