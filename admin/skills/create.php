<?php
require_once __DIR__ . '/../../includes/admin-helpers.php';
requireAdmin();
require_database();

$adminTitle = 'Tambah Skill';
$skill = [
    'name' => '',
    'category' => 'Frontend',
    'level_text' => '',
    'sort_order' => 0,
    'is_active' => 1,
];

if (is_post()) {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        flash('error', 'CSRF token tidak valid.');
        redirect('admin/skills/create.php');
    }

    $skill = array_merge($skill, skill_form_data($_POST));
    $errors = validate_skill_data($skill);

    if ($errors) {
        flash('error', implode(' ', $errors));
    } else {
        execute_query(
            'INSERT INTO skills (name, category, level_text, sort_order, is_active) VALUES (?, ?, ?, ?, ?)',
            [$skill['name'], $skill['category'], $skill['level_text'], $skill['sort_order'], $skill['is_active']]
        );
        flash('success', 'Skill berhasil ditambahkan.');
        redirect('admin/skills/index.php?category=' . urlencode($skill['category']));
    }
}

include __DIR__ . '/../../includes/admin-header.php';
?>
<form method="post">
    <?= csrf_field(); ?>
    <?php include __DIR__ . '/form-fields.php'; ?>
</form>
<?php include __DIR__ . '/../../includes/admin-footer.php'; ?>
