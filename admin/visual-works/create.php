<?php
require_once __DIR__ . '/../../includes/admin-helpers.php';
requireAdmin();
require_database();

$adminTitle = 'Tambah Visual Work';
$visual = [
    'title' => '',
    'category' => 'Lokomotif',
    'location' => '',
    'image' => '',
    'caption' => '',
    'is_featured' => 0,
    'is_active' => 1,
    'sort_order' => 0,
];

if (is_post()) {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        flash('error', 'CSRF token tidak valid.');
        redirect('admin/visual-works/create.php');
    }

    $visual = array_merge($visual, visual_work_form_data($_POST));
    $errors = validate_visual_work_data($visual, true);

    if ($errors) {
        flash('error', implode(' ', $errors));
    } else {
        try {
            $uploaded = uploadImage('image', 'assets/images/visual-works');
            execute_query(
                'INSERT INTO visual_works (title, category, location, image, caption, is_featured, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                [$visual['title'], $visual['category'], $visual['location'], $uploaded, $visual['caption'], $visual['is_featured'], $visual['sort_order'], $visual['is_active']]
            );
            flash('success', 'Visual work berhasil ditambahkan.');
            redirect('admin/visual-works/index.php');
        } catch (Throwable $exception) {
            flash('error', $exception->getMessage());
        }
    }
}

include __DIR__ . '/../../includes/admin-header.php';
?>
<form method="post" enctype="multipart/form-data" class="grid gap-6 xl:grid-cols-[1fr_22rem]">
    <?= csrf_field(); ?>
    <?php include __DIR__ . '/form-fields.php'; ?>
</form>
<?php include __DIR__ . '/../../includes/admin-footer.php'; ?>
