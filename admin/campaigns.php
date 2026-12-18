<?php require __DIR__.'/_header.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $id=(int)($_POST['id']??0); $act=$_POST['action']??'';
    if($act==='save'){
        $t=trim($_POST['title']); $d=trim($_POST['description']); $ty=$_POST['discount_type']==='fixed'?'fixed':'percent'; $v=max(0,(float)str_replace(',','.',$_POST['discount_value'])); if($ty==='percent')$v=min(100,$v);
        $code=strtoupper(trim($_POST['code']))?:null; $sd=$_POST['start_date']?:null; $ed=$_POST['end_date']?:null; $a=isset($_POST['active'])?1:0;
        if($t==='') flash('Başlık gerekli.','err');
        elseif($id){ $pdo->prepare("UPDATE campaigns SET title=?,description=?,discount_type=?,discount_value=?,code=?,start_date=?,end_date=?,active=? WHERE id=?")->execute([$t,$d,$ty,$v,$code,$sd,$ed,$a,$id]); flash('Kampanya güncellendi.'); }
        else{ $pdo->prepare("INSERT INTO campaigns(title,description,discount_type,discount_value,code,start_date,end_date,active) VALUES(?,?,?,?,?,?,?,?)")->execute([$t,$d,$ty,$v,$code,$sd,$ed,$a]); flash('Kampanya eklendi.'); }
    } elseif($act==='delete'){ $pdo->prepare("DELETE FROM campaigns WHERE id=?")->execute([$id]); flash('Kampanya silindi.'); }
    redirect('admin/campaigns.php');
}
$list=$pdo->query("SELECT * FROM campaigns ORDER BY id DESC")->fetchAll(); $e=['id'=>0,'title'=>'','description'=>'','discount_type'=>'percent','discount_value'=>10,'code'=>'','start_date'=>'','end_date'=>'','active'=>1];
if(isset($_GET['edit'])) foreach($list as $x) if($x['id']==(int)$_GET['edit']) $e=$x; ?>
<h1>Kampanya & İndirimler</h1>
<form class="panel" method="post"><h3><?= $e['id']?'Kampanyayı Düzenle':'Yeni Kampanya' ?></h3><?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= $e['id'] ?>">
<div class="row"><div class="fg"><label>Başlık</label><input name="title" required value="<?= e($e['title']) ?>"></div><div class="fg"><label>İndirim Türü</label><select name="discount_type"><option value="percent" <?= $e['discount_type']==='percent'?'selected':'' ?>>Yüzde (%)</option><option value="fixed" <?= $e['discount_type']==='fixed'?'selected':'' ?>>Sabit tutar (₺)</option></select></div><div class="fg"><label>Değer</label><input name="discount_value" value="<?= e($e['discount_value']) ?>"></div><div class="fg"><label>Kod</label><input name="code" value="<?= e($e['code']) ?>"><small>Boş bırakılırsa herkese otomatik uygulanır.</small></div></div>
<div class="row"><div class="fg"><label>Başlangıç</label><input type="date" name="start_date" value="<?= e($e['start_date']) ?>"></div><div class="fg"><label>Bitiş</label><input type="date" name="end_date" value="<?= e($e['end_date']) ?>"></div></div>
<div class="fg"><label>Açıklama (ana sayfada görünür)</label><input name="description" value="<?= e($e['description']) ?>"></div><label class="chk"><input type="checkbox" name="active" <?= $e['active']?'checked':'' ?>> Aktif</label><br><button class="btn btn-gold btn-sm">Kaydet</button> <?php if($e['id']): ?><a class="btn btn-sm" href="campaigns.php">Vazgeç</a><?php endif; ?></form>
<div class="panel table-wrap"><table><tr><th>Başlık</th><th>İndirim</th><th>Kod</th><th>Tarih</th><th>Durum</th><th></th></tr><?php foreach($list as $c): ?><tr><td><?= e($c['title']) ?></td><td><?= $c['discount_type']==='percent'?'%'.(float)$c['discount_value']:money($c['discount_value']) ?></td><td><?= e($c['code']?:'Otomatik') ?></td><td><?= e($c['start_date']?:'—') ?> / <?= e($c['end_date']?:'—') ?></td><td><?= $c['active']?'Aktif':'Pasif' ?></td><td class="actions"><a class="btn btn-sm" href="?edit=<?= $c['id'] ?>">Düzenle</a><form method="post" class="inline" data-confirm="Silinsin mi?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $c['id'] ?>"><button class="btn btn-sm btn-danger">Sil</button></form></td></tr><?php endforeach; ?></table></div>
<?php require __DIR__.'/_footer.php'; ?>
