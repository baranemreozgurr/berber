</main>
<footer><div class="container"><div class="grid">
<div><a class="logo" href="<?= url() ?>"><?= e(setting('site_name')) ?></a><p class="muted"><?= e(setting('tagline')) ?></p>
<?php if(setting('instagram')): ?><a href="<?= e(setting('instagram')) ?>" target="_blank" rel="noopener">Instagram ↗</a><?php endif; ?></div>
<div><h4>Sayfalar</h4><ul><li><a href="<?= url('services.php') ?>">Hizmetler</a></li><li><a href="<?= url('prices.php') ?>">Fiyat Listesi</a></li><li><a href="<?= url('team.php') ?>">Ekibimiz</a></li><li><a href="<?= url('booking.php') ?>">Randevu Al</a></li></ul></div>
<div><h4>İletişim</h4><ul><li><?= e(setting('address')) ?></li><li><a href="tel:<?= e(preg_replace('/[^\d+]/','',setting('phone'))) ?>"><?= e(setting('phone')) ?></a></li><li><?= e(setting('email')) ?></li><li><?= e(setting('work_hours_text')) ?></li></ul></div>
</div><div class="copy">© <?= date('Y') ?> <?= e(setting('site_name')) ?>. Tüm hakları saklıdır.</div></div></footer>
<?php if(setting('whatsapp')): ?><a class="wa" target="_blank" rel="noopener" aria-label="WhatsApp" href="https://wa.me/<?= e(preg_replace('/\D/','',setting('whatsapp'))) ?>?text=<?= urlencode('Merhaba, randevu almak istiyorum.') ?>">✆</a><?php endif; ?>
<script src="<?= url('assets/js/app.js') ?>?v=1"></script></body></html>
