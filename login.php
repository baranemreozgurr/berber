<?php
require __DIR__.'/includes/functions.php';
if(user()) redirect(is_admin()?'admin/':'account.php');
if($_SERVER['REQUEST_METHOD']==='POST'){
    if(($_SESSION['lock']??0)>time()) flash('Çok fazla hatalı deneme. Lütfen 5 dakika sonra tekrar deneyin.','err');
    else{
        $s=$pdo->prepare("SELECT * FROM users WHERE email=?"); $s->execute([trim($_POST['email']??'')]); $r=$s->fetch();
        if($r && password_verify($_POST['password']??'',$r['password_hash'])){
            $_SESSION['fails']=0; $after=$_SESSION['after']??''; login_user($r['id']);
            if($r['role']==='admin') redirect('admin/');
            redirect(preg_match('#^/[^/\\\\]#',$after)?$after:'account.php');
        }
        $_SESSION['fails']=($_SESSION['fails']??0)+1; if($_SESSION['fails']>=5){ $_SESSION['lock']=time()+300; $_SESSION['fails']=0; }
        flash('E-posta veya şifre hatalı.','err');
    }
    redirect('login.php');
}
$pageTitle='Giriş Yap'; include __DIR__.'/includes/header.php'; ?>
<div class="container"><form class="card box" method="post"><h2>Giriş Yap</h2><?= csrf_field() ?>
<div class="fg"><label>E-posta</label><input type="email" name="email" required autofocus></div><div class="fg"><label>Şifre</label><input type="password" name="password" required></div>
<button class="btn btn-gold">Giriş</button> <p class="muted">Hesabınız yok mu? <a href="<?= url('register.php') ?>">Kayıt olun</a></p></form></div>
<?php include __DIR__.'/includes/footer.php'; ?>
