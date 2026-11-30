<?php
require_once __DIR__ . '/_layout.php';
if(!module_enabled('services')){ header('Location: /admin/index.php'); exit; }
$msg=''; $err=''; $edit=null;
try{
  $db=db();
  if($_SERVER['REQUEST_METHOD']==='POST' && csrf_check($_POST['csrf']??'')){
    $action=$_POST['action']??'';
    if($action==='save'){
      $id=(int)($_POST['id']??0);
      $data=[trim($_POST['slug']??''),(float)($_POST['price']??0),(int)($_POST['duration_min']??30),trim($_POST['image']??''),(int)($_POST['active']??1),
        trim($_POST['name_es']??''),trim($_POST['name_en']??''),trim($_POST['name_pt']??''),trim($_POST['name_fr']??''),trim($_POST['name_it']??''),
        trim($_POST['desc_es']??''),trim($_POST['desc_en']??''),trim($_POST['desc_pt']??''),trim($_POST['desc_fr']??''),trim($_POST['desc_it']??'')];
      if($id>0){ $st=$db->prepare("UPDATE services SET slug=?,price=?,duration_min=?,image=?,active=?,name_es=?,name_en=?,name_pt=?,name_fr=?,name_it=?,desc_es=?,desc_en=?,desc_pt=?,desc_fr=?,desc_it=? WHERE id=?"); $st->execute([...$data,$id]); $msg='Servicio actualizado.'; }
      else { $st=$db->prepare("INSERT INTO services(slug,price,duration_min,image,active,name_es,name_en,name_pt,name_fr,name_it,desc_es,desc_en,desc_pt,desc_fr,desc_it) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)"); $st->execute($data); $msg='Servicio creado.'; }
    }
    if($action==='delete'){ $db->prepare("DELETE FROM services WHERE id=?")->execute([(int)$_POST['id']]); $msg='Servicio eliminado.'; }
  }
  if(isset($_GET['edit'])){ $st=$db->prepare("SELECT * FROM services WHERE id=?"); $st->execute([(int)$_GET['edit']]); $edit=$st->fetch(); }
  $rows=$db->query("SELECT * FROM services ORDER BY id DESC")->fetchAll();
}catch(Throwable $e){ $err='Error de base de datos.'; $rows=[]; }
admin_header('Servicios','services');
?>
<h1 style="font-family:Cinzel,serif;margin-top:0">Servicios</h1>
<?php if($msg): ?><div class="notice ok"><?= e($msg) ?></div><?php endif; ?><?php if($err): ?><div class="notice err"><?= e($err) ?></div><?php endif; ?>
<div class="grid-2">
  <div class="card form-wrap"><h3><?= $edit?'Editar servicio':'Nuevo servicio' ?></h3>
    <form method="post" class="form-grid">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int)($edit['id']??0) ?>">
      <div><label>Slug</label><input name="slug" value="<?= e($edit['slug']??'') ?>" required></div>
      <div><label>Precio €</label><input type="number" step="0.01" name="price" value="<?= e($edit['price']??'0') ?>"></div>
      <div><label>Duración (min)</label><input type="number" name="duration_min" value="<?= e($edit['duration_min']??30) ?>"></div>
      <div><label>Activo</label><select name="active"><option value="1" <?= (int)($edit['active']??1)===1?'selected':'' ?>>Sí</option><option value="0" <?= (int)($edit['active']??1)===0?'selected':'' ?>>No</option></select></div>
      <div class="full"><label>Imagen (URL)</label><input name="image" value="<?= e($edit['image']??'') ?>"></div>
      <?php foreach(['es','en','pt','fr','it'] as $l): ?><div><label>Nombre <?= strtoupper($l) ?></label><input name="name_<?= $l ?>" value="<?= e($edit['name_'.$l]??'') ?>" <?= $l==='es'?'required':'' ?>></div><?php endforeach; ?>
      <?php foreach(['es','en','pt','fr','it'] as $l): ?><div class="full"><label>Descripción <?= strtoupper($l) ?></label><textarea name="desc_<?= $l ?>" style="min-height:70px"><?= e($edit['desc_'.$l]??'') ?></textarea></div><?php endforeach; ?>
      <div class="full"><button class="btn btn-primary" type="submit">Guardar</button> <?php if($edit): ?><a class="btn btn-ghost" href="/admin/services.php">Cancelar</a><?php endif; ?></div>
    </form>
  </div>
  <div class="card form-wrap admin-table-wrap"><h3>Listado</h3><table class="table"><tr><th>ID</th><th>Nombre</th><th>Precio</th><th>Duración</th><th></th></tr>
  <?php foreach($rows as $r): ?><tr><td><?= (int)$r['id'] ?></td><td><?= e($r['name_es']) ?></td><td><?= number_format((float)$r['price'],2) ?>€</td><td><?= (int)$r['duration_min'] ?> min</td><td>
    <a class="btn btn-ghost" style="padding:.3rem .5rem" href="?edit=<?= (int)$r['id'] ?>">Editar</a>
    <form method="post" style="display:inline"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn btn-ghost" style="padding:.3rem .5rem;color:#ffb4b4" onclick="return confirm('¿Eliminar?')">X</button></form>
  </td></tr><?php endforeach; ?></table></div>
</div>
<?php admin_footer(); ?>
