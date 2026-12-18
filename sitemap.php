<?php require __DIR__.'/includes/functions.php'; header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
foreach(['','about.php','services.php','prices.php','team.php','gallery.php','contact.php','booking.php'] as $p) echo '<url><loc>'.e(abs_url($p)).'</loc></url>';
echo '</urlset>';
