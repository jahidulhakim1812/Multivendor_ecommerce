<?php
require __DIR__ . '/includes/bootstrap.php';
$pg = one('SELECT * FROM pages WHERE slug = ? AND active = 1', [input('slug')]);
if (!$pg) { http_response_code(404); store_header('Page not found'); echo '<div class="container"><div class="box empty my-5"><i class="bi bi-file-earmark-x"></i><h4>Page not found</h4></div></div>'; store_footer(); exit; }
store_header($pg['title']);
?>
<div class="container"><div class="crumbs"><a href="<?= url() ?>">Home</a> / <?= e($pg['title']) ?></div><div class="box" style="max-width:860px"><h1 class="h3 mb-3"><?= e($pg['title']) ?></h1><div><?= $pg['content'] ?></div></div></div>
<?php store_footer();
