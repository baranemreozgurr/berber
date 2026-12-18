<?php
require __DIR__.'/includes/functions.php';
if(user()) redirect('account.php');
$v=['name'=>'','email'=>'','phone'=>''];
if($_SERVER['REQUEST_METHOD']==='POST'){
    foreach($v as $k=>$_) $v[$k]=trim($_POST[$k]??''); $pw=$_POST['password']??''; $v['phone']=norm_phone($v['phone']);
    $s=$pdo->prepare("SELECT 1 FROM users WHERE email=?"); $s->execute([$v['email']]);
    if(mb_strlen($v['name'])<3) flash('Ad soyad giriniz.','err');
    elseif(!filter_var($v['email'],FILTER_VALIDATE_EMAIL)) flash('Geçerli bir e-posta giriniz.','err');
    elseif(strlen($v['phone'])<12) flash('Geçerli bir telefon giriniz.','err');
    elseif(strlen($pw)<8||$pw!==($_POST['password2']??'')) flash('Şifre en az 8 karakter olmalı ve tekrarı ile aynı olmalıdır.','err');
    elseif($s->fetch()) flash('Bu e-posta ile zaten bir hesap var.','err');
    else{
        $pdo->prepare("INSERT INTO users(name,email,phone,password_hash) VALUES(?,?,?,?)")->execute([$v['name'],$v['email'],$v['phone'],password_hash($pw,PASSWORD_DEFAULT)]);
        $id=(int)$pdo->lastInsertId();
        $pdo->prepare("UPDATE appointments SET user_id=? WHERE user_id IS NULL AND customer_email=?")->execute([$id,$v['email']]); // misafir randevularını bağla
        login_user($id); flash('Hesabınız oluşturuldu, hoş geldiniz!'); redirect('account.php');
    }
}
$pageTitle='Kayıt Ol'; include __DIR__.'/includes/header.php'; ?>
<div class="container"><form class="card box" method="post"><h2>Kayıt Ol</h2><?= csrf_field() ?>
<div class="fg"><label>Ad Soyad</label><input name="name" required value="<?= e($v['name']) ?>"></div><div class="fg"><label>E-posta</label><input type="email" name="email" required value="<?= e($v['email']) ?>"></div>
<div class="fg"><label>Telefon</label><input type="tel" name="phone" required value="<?= e($v['phone']) ?>"></div><div class="fg"><label>Şifre (min. 8 karakter)</label><input type="password" name="password" required></div><div class="fg"><label>Şifre Tekrar</label><input type="password" name="password2" required></div>
<button class="btn btn-gold">Kayıt Ol</button> <p class="muted">Zaten üye misiniz? <a href="<?= url('login.php') ?>">Giriş yapın</a></p></form></div>
<?php include __DIR__.'/includes/footer.php'; ?>
