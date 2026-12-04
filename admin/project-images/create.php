<?php
require_once __DIR__ . '/../../includes/admin-helpers.php';
requireAdmin();
require_database();

$adminTitle = 'Tambah Project Image';
$projects = fetch_all('SELECT id, title, slug FROM projects ORDER BY project_type, sort_order, id');
$image = [
    'project_id' => (int)($_GET['project_id'] ?? 0),
    'caption' => '',
    'image_type' => 'Screenshot',
    'sort_order' => 0,
    'image' => '',
];

if (is_post()) {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        flash('error', 'CSRF token tidak valid.');
        redirect('admin/project-images/create.php');
    }

    $image = array_merge($image, project_image_form_data($_POST));
    $errors = validate_project_image_data($image, true);

    if ($errors) {
        flash('error', implode(' ', $errors));
    } else {
        try {
            $project = fetch_one('SELECT * FROM projects WHERE id = ?', [$image['project_id']]);
            $uploaded = uploadImage('image', project_upload_dir_by_slug($project['slug']));
            execute_query(
                'INSERT INTO project_images (project_id, image, caption, image_type, sort_order) VALUES (?, ?, ?, ?, ?)',
                [$image['project_id'], $uploaded, $image['caption'], $image['image_type'], $image['sort_order']]
            );
            flash('success', 'Screenshot project berhasil ditambahkan.');
            redirect('admin/project-images/index.php?project_id=' . $image['project_id']);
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
