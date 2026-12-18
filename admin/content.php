<?php require __DIR__.'/_header.php';
$groups=['Genel & Ana Sayfa'=>['site_name'=>['Site / İşletme Adı','text'],'tagline'=>['Slogan','text'],'hero_title'=>['Ana Sayfa Başlığı','text'],'hero_text'=>['Ana Sayfa Metni','textarea'],'hero_image'=>['Ana Sayfa Arka Plan Görseli','image']],
'Hakkımızda'=>['about_title'=>['Başlık','text'],'about_text'=>['Metin','textarea','Boş satır = yeni paragraf'],'about_image'=>['Görsel','image']],
'İletişim & Sosyal Medya'=>['phone'=>['Telefon','text'],'whatsapp'=>['WhatsApp Numarası','text','Ülke koduyla, örn: 905551234567'],'email'=>['E-posta','text'],'address'=>['Adres','text'],'work_hours_text'=>['Çalışma Saatleri (metin)','text'],'instagram'=>['Instagram Adresi','text','https://instagram.com/kullaniciadi'],'maps_embed_url'=>['Google Maps Embed URL','text','Maps > Paylaş > Harita Yerleştir > iframe içindeki src adresi. Boşsa adresten otomatik üretilir.'],'maps_link'=>['Google Maps Yol Tarifi Linki','text']],
'SEO'=>['meta_description'=>['Site Açıklaması (meta description)','textarea']],
'Randevu Kuralları'=>['slot_interval'=>['Randevu Saat Aralığı (dk)','number'],'min_notice_hours'=>['En Erken Randevu (saat sonrası)','number'],'cancel_hours'=>['İptal/Değişiklik Son Süre (saat önce)','number'],'auto_confirm'=>['Randevuları Otomatik Onayla','check'],'review_auto_approve'=>['Yorumları Otomatik Yayınla','check']]];
if($_SERVER['REQUEST_METHOD']==='POST'){ foreach($groups as $f) fields_save($f); flash('İçerikler kaydedildi.'); redirect('admin/content.php'); } ?>
<h1>Site İçeriği & Ayarlar</h1><form method="post" enctype="multipart/form-data"><?= csrf_field() ?>
<?php foreach($groups as $t=>$f): ?><div class="panel"><h3><?= e($t) ?></h3><?php fields_render($f); ?></div><?php endforeach; ?><button class="btn btn-gold">Tümünü Kaydet</button></form>
<?php require __DIR__.'/_footer.php'; ?>
