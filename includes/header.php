<?php
$pageTitle = ($pageTitle ?? '') ? $pageTitle.' | '.setting('site_name') : setting('site_name').' - '.setting('tagline');
$pageDesc = $pageDesc ?? setting('meta_description');
$cur = basename($_SERVER['SCRIPT_NAME']); $u = user();
$nav = ['index.php'=>'Ana Sayfa','about.php'=>'Hakkımızda','services.php'=>'Hizmetler','prices.php'=>'Fiyatlar','team.php'=>'Ekibimiz','gallery.php'=>'Galeri','contact.php'=>'İletişim'];
$rt = $pdo->query("SELECT ROUND(AVG(rating),1) a, COUNT(*) c FROM reviews WHERE approved=1")->fetch();
?><!DOCTYPE html>
<html lang="tr"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($pageTitle) ?></title><meta name="description" content="<?= e($pageDesc) ?>">
<link rel="canonical" href="<?= e(abs_url(ltrim($_SERVER['SCRIPT_NAME'],'/') === 'index.php' ? '' : basename($_SERVER['SCRIPT_NAME']))) ?>">
<meta property="og:title" content="<?= e($pageTitle) ?>"><meta property="og:description" content="<?= e($pageDesc) ?>"><meta property="og:type" content="website"><meta property="og:locale" content="tr_TR">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= url('assets/css/style.css') ?>?v=1">
<script type="application/ld+json"><?= json_encode(array_filter(['@context'=>'https://schema.org','@type'=>'BarberShop','name'=>setting('site_name'),'url'=>abs_url(),'telephone'=>setting('phone'),'address'=>setting('address'),'openingHours'=>setting('work_hours_text'),'sameAs'=>[setting('instagram')],'aggregateRating'=>$rt['c']>0?['@type'=>'AggregateRating','ratingValue'=>$rt['a'],'reviewCount'=>$rt['c']]:null]),JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) ?></script>
</head><body>
<header class="nav"><div class="container">
<a class="logo" href="<?= url() ?>"><?= e(setting('site_name')) ?></a>
<button class="nav-toggle" aria-label="Menü">☰</button>
<nav class="menu">
<?php foreach($nav as $f=>$l): ?><a href="<?= url($f) ?>" class="<?= $cur===$f?'on':'' ?>"><?= $l ?></a><?php endforeach; ?>
<?php if($u): ?><a href="<?= url($u['role']==='admin'?'admin/':'account.php') ?>"><?= $u['role']==='admin'?'Yönetim':'Hesabım' ?></a><?php else: ?><a href="<?= url('login.php') ?>">Giriş</a><?php endif; ?>
<a class="btn btn-gold btn-sm" href="<?= url('booking.php') ?>">Randevu Al</a>
</nav></div></header>
<main><div class="container"><?php show_flash(); ?></div>
