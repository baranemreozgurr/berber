<?php require __DIR__.'/_header.php';
$c=fn($sql,$p=[])=>(function() use($pdo,$sql,$p){$s=$pdo->prepare($sql);$s->execute($p);return $s->fetchColumn();})();
$act="status<>'cancelled' AND status<>'noshow'"; $wk=date('Y-m-d',strtotime('monday this week')); $mo=date('Y-m-01');
$st=['Bugün'=>$c("SELECT COUNT(*) FROM appointments WHERE appt_date=CURDATE() AND $act"),'Bu Hafta'=>$c("SELECT COUNT(*) FROM appointments WHERE appt_date BETWEEN ? AND DATE_ADD(?,INTERVAL 6 DAY) AND $act",[$wk,$wk]),'Bu Ay'=>$c("SELECT COUNT(*) FROM appointments WHERE appt_date>=? AND appt_date<=LAST_DAY(?) AND $act",[$mo,$mo]),
'Onay Bekleyen'=>$c("SELECT COUNT(*) FROM appointments WHERE status='pending' AND appt_date>=CURDATE()"),'Aylık Gelir'=>money($c("SELECT COALESCE(SUM(price),0) FROM appointments WHERE status='completed' AND appt_date>=? AND appt_date<=LAST_DAY(?)",[$mo,$mo])),'Müşteri'=>$c("SELECT COUNT(*) FROM users WHERE role='customer'")];
$days=[]; for($i=6;$i>=0;$i--){ $d=date('Y-m-d',strtotime("-$i day")); $days[$d]=(int)$c("SELECT COUNT(*) FROM appointments WHERE appt_date=? AND $act",[$d]); } $max=max($days)?:1;
$today=$pdo->query("SELECT a.*,s.name sn,st.name stn FROM appointments a JOIN services s ON s.id=a.service_id JOIN staff st ON st.id=a.staff_id WHERE a.appt_date=CURDATE() AND a.status NOT IN ('cancelled','noshow') ORDER BY a.start_time")->fetchAll(); ?>
<h1>Genel Bakış</h1><div class="stats"><?php foreach($st as $l=>$v): ?><div class="stat"><b><?= e($v) ?></b><span><?= e($l) ?></span></div><?php endforeach; ?></div>
<div class="panel"><h3>Son 7 Gün Randevu Sayısı</h3><div class="bars"><?php foreach($days as $d=>$n): ?><div><small><?= $n ?></small><i style="height:<?= round($n/$max*100) ?>%"></i><?= date('d.m',strtotime($d)) ?></div><?php endforeach; ?></div></div>
<div class="panel"><h3>Bugünün Randevuları</h3><div class="table-wrap"><table><tr><th>Saat</th><th>Müşteri</th><th>Hizmet</th><th>Berber</th><th>Durum</th></tr>
<?php foreach($today as $a): ?><tr><td><?= e(substr($a['start_time'],0,5)) ?></td><td><?= e($a['customer_name']) ?><br><small><?= e($a['customer_phone']) ?></small></td><td><?= e($a['sn']) ?></td><td><?= e($a['stn']) ?></td><td><?= badge($a['status']) ?></td></tr><?php endforeach; if(!$today) echo '<tr><td colspan="5" class="muted">Bugün randevu yok.</td></tr>'; ?></table></div></div>
<?php require __DIR__.'/_footer.php'; ?>
