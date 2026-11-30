<?php
require_once __DIR__ . '/_layout.php';
$counts=['orders'=>0,'bookings'=>0,'products'=>0,'contacts'=>0]; $recentOrders=[]; $recentBookings=[];
try{
  $db=db();
  $counts['orders']=(int)$db->query("SELECT COUNT(*) c FROM orders")->fetch()['c'];
  $counts['bookings']=(int)$db->query("SELECT COUNT(*) c FROM bookings")->fetch()['c'];
  $counts['products']=(int)$db->query("SELECT COUNT(*) c FROM products")->fetch()['c'];
  $counts['contacts']=(int)$db->query("SELECT COUNT(*) c FROM contacts")->fetch()['c'];
  $recentOrders=$db->query("SELECT * FROM orders ORDER BY id DESC LIMIT 5")->fetchAll();
  $recentBookings=$db->query("SELECT b.*, s.name_es service_name FROM bookings b LEFT JOIN services s ON s.id=b.service_id ORDER BY b.id DESC LIMIT 5")->fetchAll();
}catch(Throwable $e){}
admin_header('Dashboard','dash');
?>
<h1 style="font-family:Cinzel,serif;margin-top:0">Dashboard</h1>
<div class="admin-cards">
  <div class="card stat"><strong><?= $counts['orders'] ?></strong><span>Pedidos</span></div>
  <div class="card stat"><strong><?= $counts['bookings'] ?></strong><span>Reservas</span></div>
  <div class="card stat"><strong><?= $counts['products'] ?></strong><span>Productos</span></div>
  <div class="card stat"><strong><?= $counts['contacts'] ?></strong><span>Contactos</span></div>
</div>
<div class="grid-2">
  <div class="card form-wrap admin-table-wrap"><h3>Pedidos recientes</h3><table class="table"><tr><th>ID</th><th>Cliente</th><th>Total</th><th>Estado</th></tr>
  <?php foreach($recentOrders as $o): ?><tr><td>#<?= (int)$o['id'] ?></td><td><?= e($o['customer_name']) ?></td><td><?= number_format((float)$o['total'],2) ?> ?</td><td><span class="badge-status s-<?= e($o['status']) ?>"><?= e($o['status']) ?></span></td></tr><?php endforeach; ?>
  <?php if(!$recentOrders): ?><tr><td colspan="4" class="muted">Sin datos</td></tr><?php endif; ?></table></div>
  <div class="card form-wrap admin-table-wrap"><h3>Reservas recientes</h3><table class="table"><tr><th>ID</th><th>Cliente</th><th>Servicio</th><th>Estado</th></tr>
  <?php foreach($recentBookings as $b): ?><tr><td>#<?= (int)$b['id'] ?></td><td><?= e($b['name']) ?></td><td><?= e($b['service_name'] ?? '-') ?></td><td><span class="badge-status s-<?= e($b['status']) ?>"><?= e($b['status']) ?></span></td></tr><?php endforeach; ?>
  <?php if(!$recentBookings): ?><tr><td colspan="4" class="muted">Sin datos</td></tr><?php endif; ?></table></div>
</div>
<?php admin_footer(); ?>
