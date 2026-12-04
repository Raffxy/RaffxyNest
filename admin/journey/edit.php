<?php
require_once __DIR__ . '/../../includes/admin-helpers.php';
requireAdmin();
require_database();

$id = (int)($_GET['id'] ?? 0);
$journeyItem = $id > 0 ? fetch_one('SELECT * FROM journey WHERE id = ?', [$id]) : null;

if (!$journeyItem) {
    flash('error', 'Journey tidak ditemukan.');
    redirect('admin/journey/index.php');
}

$adminTitle = 'Edit Journey';

if (is_post()) {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        flash('error', 'CSRF token tidak valid.');
        redirect('admin/journey/edit.php?id=' . $id);
    }

    $journeyItem = array_merge($journeyItem, journey_form_data($_POST));
    $errors = validate_journey_data($journeyItem);

    if ($errors) {
        flash('error', implode(' ', $errors));
    } else {
        execute_query(
            'UPDATE journey SET title = ?, description = ?, period_label = ?, sort_order = ?, is_active = ? WHERE id = ?',
            [$journeyItem['title'], $journeyItem['description'], $journeyItem['period_label'], $journeyItem['sort_order'], $journeyItem['is_active'], $id]
        );
        flash('success', 'Journey berhasil diperbarui.');
        redirect('admin/journey/edit.php?id=' . $id);
    }
}

include __DIR__ . '/../../includes/admin-header.php';
?>
<form method="post">
    <?= csrf_field(); ?>
    <?php include __DIR__ . '/form-fields.php'; ?>
</form>
<?php include __DIR__ . '/../../includes/admin-footer.php'; ?>
