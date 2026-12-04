<?php
require_once __DIR__ . '/../../includes/admin-helpers.php';
requireAdmin();
require_database();

$id = (int)($_GET['id'] ?? 0);
$image = $id > 0 ? fetch_one('SELECT * FROM project_images WHERE id = ?', [$id]) : null;

if (!$image) {
    flash('error', 'Screenshot tidak ditemukan.');
    redirect('admin/project-images/index.php');
}

$adminTitle = 'Edit Project Image';
$projects = fetch_all('SELECT id, title, slug FROM projects ORDER BY project_type, sort_order, id');

if (is_post()) {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        flash('error', 'CSRF token tidak valid.');
        redirect('admin/project-images/edit.php?id=' . $id);
    }

    $image = array_merge($image, project_image_form_data($_POST));
    $errors = validate_project_image_data($image, false);

    if ($errors) {
        flash('error', implode(' ', $errors));
    } else {
        try {
            $project = fetch_one('SELECT * FROM projects WHERE id = ?', [$image['project_id']]);
            $imagePath = $image['image'] ?? '';
            $uploaded = uploadImage('image', project_upload_dir_by_slug($project['slug']), $imagePath ?: null);
            if ($uploaded) {
                $imagePath = $uploaded;
            }

            execute_query(
                'UPDATE project_images SET project_id = ?, image = ?, caption = ?, image_type = ?, sort_order = ? WHERE id = ?',
                [$image['project_id'], $imagePath, $image['caption'], $image['image_type'], $image['sort_order'], $id]
            );
            flash('success', 'Screenshot project berhasil diperbarui.');
            redirect('admin/project-images/edit.php?id=' . $id);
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
