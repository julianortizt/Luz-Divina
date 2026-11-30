<?php
$pageTitle = 'Contacto | Luz Divina Consultas Espirituales';
require_once __DIR__ . '/includes/bootstrap.php';
$lang=current_lang(); if(!module_enabled('contact')){ header('Location: /index.php?lang='.$lang); exit; }
$ok=false; $err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  if(!csrf_check($_POST['csrf'] ?? '')) $err='Sesión inválida.';
  else{
    $name=trim($_POST['name'] ?? ''); $email=trim($_POST['email'] ?? ''); $phone=trim($_POST['phone'] ?? ''); $subject=trim($_POST['subject'] ?? ''); $message=trim($_POST['message'] ?? '');
    if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||$message==='') $err='Completa los campos requeridos.';
    else{
      try{ $st=db()->prepare("INSERT INTO contacts(name,email,phone,subject,message) VALUES(?,?,?,?,?)"); $st->execute([$name,$email,$phone,$subject,$message]); $ok=true; }
      catch(Throwable $e){ $err='No se pudo enviar el mensaje.'; }
    }
  }
}
require_once __DIR__ . '/includes/header.php'; ?>
<section class="page-hero"><div class="container"><span class="badge"><?= e(t('section.contact')) ?></span><h1><?= e(t('section.contact')) ?></h1><p><?= e(c('contact_page_lead')) ?></p></div></section>
<section class="section"><div class="container grid-2">
  <div class="form-wrap reveal">
    <?php if($ok): ?><div class="notice ok"><?= e(t('contact.success')) ?></div><?php endif; ?><?php if($err): ?><div class="notice err"><?= e($err) ?></div><?php endif; ?>
    <form method="post" class="form-grid">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <div><label><?= e(t('booking.name')) ?></label><input name="name" required></div>
      <div><label><?= e(t('booking.email')) ?></label><input type="email" name="email" required></div>
      <div><label><?= e(t('booking.phone')) ?></label><input name="phone"></div>
      <div><label><?= e(c('contact_subject_label')) ?></label><input name="subject"></div>
      <div class="full"><label><?= e(t('booking.message')) ?></label><textarea name="message" required></textarea></div>
      <div class="full"><button class="btn btn-primary" type="submit"><?= e(t('btn.send')) ?></button></div>
    </form>
  </div>
  <div class="reveal">
    <div class="card feature"><div class="icon-circle">✦</div><h3><?= e(c('contact_card1_title')) ?></h3><p><?= e(c('contact_card1_text')) ?></p></div>
    <div class="card feature" style="margin-top:1rem"><div class="icon-circle">☾</div><h3><?= e(c('contact_card2_title')) ?></h3><p><?= e(c('contact_card2_text')) ?></p></div>
  </div>
</div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
