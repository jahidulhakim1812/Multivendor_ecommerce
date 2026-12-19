<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require_role('vendor'); $v = current_vendor(); $vid = (int)$v['id'];
$cats = ['Marketing', 'Packaging', 'Rent', 'Staff', 'Delivery', 'Utilities', 'Equipment', 'Other'];
$edit = ($_GET['edit'] ?? '') !== '' ? one('SELECT * FROM vendor_expenses WHERE id = ? AND vendor_id = ?', [(int)$_GET['edit'], $vid]) : null;
if (is_post()) {
    $act = $_POST['action'] ?? ''; $id = (int)($_POST['id'] ?? 0);
    if ($act === 'save') {
        $title = trim($_POST['title'] ?? ''); $amt = (float)($_POST['amount'] ?? 0); $date = $_POST['expense_date'] ?? '';
        if ($title === '' || $amt <= 0 || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) flash('error', 'Enter a title, a date and an amount above zero.');
        else { $data = ['title' => mb_substr($title, 0, 150), 'category' => in_array($_POST['category'] ?? '', $cats) ? $_POST['category'] : 'Other', 'amount' => $amt, 'expense_date' => $date, 'note' => mb_substr(trim($_POST['note'] ?? ''), 0, 250) ?: null];
            if ($id && val('SELECT id FROM vendor_expenses WHERE id = ? AND vendor_id = ?', [$id, $vid])) update('vendor_expenses', $data, 'id = ?', [$id]); else insert('vendor_expenses', $data + ['vendor_id' => $vid]);
            flash('success', 'Expense saved.'); }
    } elseif ($act === 'delete') { q('DELETE FROM vendor_expenses WHERE id = ? AND vendor_id = ?', [$id, $vid]); flash('success', 'Expense deleted.'); }
    redirect('vendor/expenses.php' . qs([], ['page', 'edit']));
}
[$from, $to] = date_range();
$rows = all('SELECT * FROM vendor_expenses WHERE vendor_id = ? AND expense_date BETWEEN ? AND ? ORDER BY expense_date DESC, id DESC', [$vid, $from, $to]);
$total = array_sum(array_column($rows, 'amount'));
$e = $edit ?: ['id' => 0, 'title' => '', 'category' => 'Marketing', 'amount' => '', 'expense_date' => date('Y-m-d'), 'note' => ''];
panel_header('vendor', 'Expenses', 'expenses');
?>
<div class="row g-3"><div class="col-lg-4"><div class="card-box"><h5><?= $edit ? 'Edit expense' : 'Record an expense' ?></h5><p class="small text-muted">Business costs you pay yourself (ads, rent, packaging, staff…). They are deducted in your profit &amp; loss report.</p>
<form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int)$e['id'] ?>">
 <label class="form-label">What was it for?</label><input class="form-control mb-3" name="title" value="<?= e($e['title']) ?>" required maxlength="150">
 <div class="row"><div class="col-6"><label class="form-label">Category</label><select class="form-select mb-3" name="category"><?php foreach ($cats as $c): ?><option <?= $e['category'] === $c ? 'selected' : '' ?>><?= $c ?></option><?php endforeach; ?></select></div><div class="col-6"><label class="form-label">Amount</label><input type="number" step="0.01" min="0.01" class="form-control mb-3" name="amount" value="<?= e($e['amount']) ?>" required></div></div>
 <label class="form-label">Date</label><input type="date" class="form-control mb-3" name="expense_date" value="<?= e($e['expense_date']) ?>" required><label class="form-label">Note</label><input class="form-control mb-3" name="note" value="<?= e($e['note']) ?>" maxlength="250">
 <button class="btn btn-primary"><?= $edit ? 'Update' : 'Add expense' ?></button> <?php if ($edit): ?><a class="btn btn-outline-secondary" href="<?= url('vendor/expenses.php') ?>">Cancel</a><?php endif; ?></form></div></div>
<div class="col-lg-8"><form class="toolbar" method="get"><input type="date" name="from" value="<?= e($from) ?>" class="form-control"><input type="date" name="to" value="<?= e($to) ?>" class="form-control"><button class="btn btn-primary">Filter</button><span class="ms-auto fw-bold">Total <?= e(money($total)) ?></span></form>
<div class="card-box p-0"><div class="table-responsive"><table class="table tbl align-middle mb-0"><thead><tr><th>Date</th><th>Expense</th><th>Category</th><th class="text-end">Amount</th><th></th></tr></thead><tbody><?php foreach ($rows as $r): ?><tr><td><?= d($r['expense_date']) ?></td><td><?= e($r['title']) ?><?php if ($r['note']): ?><div class="small text-muted"><?= e($r['note']) ?></div><?php endif; ?></td><td><span class="badge text-bg-light border"><?= e($r['category']) ?></span></td><td class="text-end"><?= e(money($r['amount'])) ?></td><td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-primary" href="?edit=<?= $r['id'] ?>">Edit</a> <form method="post" class="d-inline" data-confirm="Delete expense?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></td></tr><?php endforeach; ?><?php if (!$rows): ?><tr><td colspan="5" class="empty"><i class="bi bi-wallet2"></i>No expenses in this period</td></tr><?php endif; ?></tbody></table></div></div></div></div>
<?php panel_footer();
