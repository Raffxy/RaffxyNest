<?php
require_once __DIR__ . '/../../includes/admin-helpers.php';
requireAdmin();
require_database();

$adminTitle = 'Tambah Journey';
$journeyItem = [
    'title' => '',
    'description' => '',
    'period_label' => '',
    'sort_order' => 0,
    'is_active' => 1,
];

if (is_post()) {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        flash('error', 'CSRF token tidak valid.');
        redirect('admin/journey/create.php');
    }

    $journeyItem = array_merge($journeyItem, journey_form_data($_POST));
    $errors = validate_journey_data($journeyItem);

    if ($errors) {
        flash('error', implode(' ', $errors));
    } else {
        execute_query(
            'INSERT INTO journey (title, description, period_label, sort_order, is_active) VALUES (?, ?, ?, ?, ?)',
            [$journeyItem['title'], $journeyItem['description'], $journeyItem['period_label'], $journeyItem['sort_order'], $journeyItem['is_active']]
        );
        flash('success', 'Journey berhasil ditambahkan.');
        redirect('admin/journey/index.php');
    }
}

include __DIR__ . '/../../includes/admin-header.php';
?>
<form method="post">
    <?= csrf_field(); ?>
    <?php include __DIR__ . '/form-fields.php'; ?>
</form>
<?php include __DIR__ . '/../../includes/admin-footer.php'; ?>
