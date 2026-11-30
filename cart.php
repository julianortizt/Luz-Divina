<?php
$pageTitle = 'Carrito | Luz Divina Consultas Espirituales';
require_once __DIR__ . '/includes/bootstrap.php';
$lang=current_lang(); if(!module_enabled('shop')){ header('Location: /index.php?lang='.$lang); exit; } $lang=current_lang();
$ok=false;$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  if(!csrf_check($_POST['csrf'] ?? '')) $err='Sesión inválida.';
  else {
    $items = json_decode($_POST['items'] ?? '[]', true);
    $name=trim($_POST['name'] ?? ''); $email=trim($_POST['email'] ?? ''); $phone=trim($_POST['phone'] ?? '');
    $country=trim($_POST['country'] ?? ''); $notes=trim($_POST['notes'] ?? '');
    if(!is_array($items) || !count($items)) $err='El carrito está vacío.';
    elseif($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL)) $err='Completa nombre y correo válidos.';
    else {
      try{
        $db=db(); $db->beginTransaction();
        $total=0; $clean=[];
        foreach($items as $it){
          $type = (($it['type'] ?? '')==='service') ? 'service' : 'product';
          $id=(int)($it['id'] ?? 0); $qty=max(1,(int)($it['qty'] ?? 1));
          if($id <= 0) continue;
          if($type==='product') $st=$db->prepare("SELECT id, name_es, price, active FROM products WHERE id=? LIMIT 1");
          else $st=$db->prepare("SELECT id, name_es, price, active FROM services WHERE id=? LIMIT 1");
          $st->execute([$id]); $row=$st->fetch();
          if(!$row || !(int)$row['active']) continue;
          $price=(float)$row['price']; $total += $price*$qty;
          $clean[]=['type'=>$type,'id'=>$id,'name'=>$row['name_es'],'price'=>$price,'qty'=>$qty];
        }
        if(!$clean) throw new RuntimeException('No hay items válidos.');
        $st=$db->prepare("INSERT INTO orders(customer_name,customer_email,customer_phone,customer_country,notes,total,status) VALUES(?,?,?,?,?,?, 'pending')");
        $st->execute([$name,$email,$phone,$country,$notes,$total]);
        $orderId=(int)$db->lastInsertId();
        $sti=$db->prepare("INSERT INTO order_items(order_id,item_type,item_id,name,price,qty) VALUES(?,?,?,?,?,?)");
        foreach($clean as $it){ $sti->execute([$orderId,$it['type'],$it['id'],$it['name'],$it['price'],$it['qty']]); }
        $db->commit();
        $ok=true;
      }catch(Throwable $e){ if(isset($db) && $db->inTransaction()) $db->rollBack(); $err='No se pudo procesar el pedido.'; }
    }
  }
}
require_once __DIR__ . '/includes/header.php'; ?>
<section class="page-hero"><div class="container"><span class="badge"><?= e(t('cart.title')) ?></span><h1><?= e(t('cart.title')) ?></h1><p>Revisa tus productos y servicios antes de finalizar el pedido.</p></div></section>
<section class="section"><div class="container grid-2">
  <div class="form-wrap reveal">
    <h2 style="font-size:1.7rem"><?= e(t('cart.title')) ?></h2>
    <div id="cartItems"></div>
    <?php if(!prices_hidden()): ?><div class="totals"><div><?= e(t('cart.total')) ?></div><span id="cartTotal">€0.00</span></div><?php endif; ?>
  </div>
  <div class="form-wrap reveal">
    <h2 style="font-size:1.7rem"><?= e(t('checkout.title')) ?></h2>
    <?php if($ok): ?><div class="notice ok"><?= e(t('checkout.success')) ?></div><script>localStorage.removeItem('luzdivina_cart');</script><?php endif; ?><?php if($err): ?><div class="notice err"><?= e($err) ?></div><?php endif; ?><form method="post" id="checkoutForm" class="form-grid">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="items" id="orderItemsInput" value="[]">
      <div><label><?= e(t('booking.name')) ?></label><input name="name" required></div>
      <div><label><?= e(t('booking.email')) ?></label><input type="email" name="email" required></div>
      <div><label><?= e(t('booking.phone')) ?></label><input name="phone"></div>
      <div><label>País</label><input name="country" value="España"></div>
      <div class="full"><label>Notas</label><textarea name="notes" placeholder="Indica detalles de envío, pago o preferencias..."></textarea></div>
      <div class="full"><button class="btn btn-primary" type="submit"><?= e(t('btn.checkout')) ?></button></div>
    </form>
    <p class="muted" style="margin-top:1rem;font-size:.9rem">El pago y envío se coordinan por contacto tras recibir el pedido (compatible con hosting compartido sin pasarela compleja inicial).</p>
  </div>
</div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
