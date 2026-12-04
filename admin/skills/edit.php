<?php
require_once __DIR__ . '/../../includes/admin-helpers.php';
requireAdmin();
require_database();

$id = (int)($_GET['id'] ?? 0);
$skill = $id > 0 ? fetch_one('SELECT * FROM skills WHERE id = ?', [$id]) : null;

if (!$skill) {
    flash('error', 'Skill tidak ditemukan.');
    redirect('admin/skills/index.php');
}

$adminTitle = 'Edit Skill';

if (is_post()) {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        flash('error', 'CSRF token tidak valid.');
        redirect('admin/skills/edit.php?id=' . $id);
    }

    $skill = array_merge($skill, skill_form_data($_POST));
    $errors = validate_skill_data($skill);

    if ($errors) {
        flash('error', implode(' ', $errors));
    } else {
        execute_query(
            'UPDATE skills SET name = ?, category = ?, level_text = ?, sort_order = ?, is_active = ? WHERE id = ?',
            [$skill['name'], $skill['category'], $skill['level_text'], $skill['sort_order'], $skill['is_active'], $id]
        );
        flash('success', 'Skill berhasil diperbarui.');
        redirect('admin/skills/edit.php?id=' . $id);
    }
}

include __DIR__ . '/../../includes/admin-header.php';
?>
<form method="post">
    <?= csrf_field(); ?>
    <?php include __DIR__ . '/form-fields.php'; ?>
</form>
<?php include __DIR__ . '/../../includes/admin-footer.php'; ?>
