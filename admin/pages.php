<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require_role('admin');
$edit = ($_GET['edit'] ?? '') !== '' ? one('SELECT * FROM pages WHERE id = ?', [(int)$_GET['edit']]) : null;
if (is_post()) {
    $act = $_POST['action'] ?? ''; $id = (int)($_POST['id'] ?? 0);
    if ($act === 'save') {
        $title = trim($_POST['title'] ?? '');
        if ($title === '') flash('error', 'Title is required.');
        else {
            $data = ['title' => $title, 'content' => $_POST['content'] ?? '', 'active' => !empty($_POST['active']) ? 1 : 0];
            if ($id) update('pages', $data, 'id = ?', [$id]); else { $data['slug'] = unique_slug('pages', $_POST['slug'] ?: $title); insert('pages', $data); }
            flash('success', 'Page saved.');
        }
    } elseif ($act === 'delete') { q('DELETE FROM pages WHERE id = ?', [$id]); flash('success', 'Page deleted.'); }
    redirect('admin/pages.php');
}
$rows = all('SELECT * FROM pages ORDER BY id');
$e = $edit ?: (isset($_GET['new']) ? ['id' => 0, 'slug' => '', 'title' => '', 'content' => '', 'active' => 1] : null);
panel_header('admin', 'Pages', 'pages');
?>
<?php if ($e): ?><div class="card-box"><h5><?= $e['id'] ? 'Edit page' : 'New page' ?></h5><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int)$e['id'] ?>">
  <div class="row g-3"><div class="col-md-8"><label class="form-label">Title</label><input class="form-control" name="title" value="<?= e($e['title']) ?>" required></div><?php if (!$e['id']): ?><div class="col-md-4"><label class="form-label">URL slug</label><input class="form-control" name="slug" placeholder="auto"></div><?php endif; ?>
  <div class="col-12"><label class="form-label">Content (HTML)</label><textarea class="form-control font-monospace" name="content" rows="14"><?= e($e['content']) ?></textarea><div class="form-text">Shown at /page.php?slug=<?= e($e['slug'] ?: 'your-slug') ?></div></div>
  <div class="col-12"><div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="active" id="pa" value="1" <?= $e['active'] ? 'checked' : '' ?>><label class="form-check-label" for="pa">Published</label></div><button class="btn btn-primary">Save page</button> <a class="btn btn-outline-secondary" href="<?= url('admin/pages.php') ?>">Cancel</a></div></div></form></div>
<?php else: ?><div class="toolbar"><a class="btn btn-primary ms-auto" href="?new=1"><i class="bi bi-plus-lg"></i> New page</a></div>
<div class="card-box p-0"><table class="table tbl align-middle mb-0"><thead><tr><th>Title</th><th>Address</th><th>Status</th><th>Updated</th><th></th></tr></thead><tbody><?php foreach ($rows as $p): ?><tr><td class="fw-semibold"><?= e($p['title']) ?></td><td><a target="_blank" href="<?= url('page.php?slug=' . $p['slug']) ?>">page.php?slug=<?= e($p['slug']) ?></a></td><td><?= badge($p['active'] ? 'active' : 'hidden') ?></td><td><?= d($p['updated_at']) ?></td><td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-primary" href="?edit=<?= $p['id'] ?>">Edit</a> <form method="post" class="d-inline" data-confirm="Delete page?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $p['id'] ?>"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
<?php panel_footer();
