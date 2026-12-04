<?php
require_once __DIR__ . '/../../includes/admin-helpers.php';
requireAdmin();
require_database();

$id = (int)($_GET['id'] ?? 0);
$visual = $id > 0 ? fetch_one('SELECT * FROM visual_works WHERE id = ?', [$id]) : null;

if (!$visual) {
    flash('error', 'Visual work tidak ditemukan.');
    redirect('admin/visual-works/index.php');
}

$adminTitle = 'Edit Visual Work';

if (is_post()) {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        flash('error', 'CSRF token tidak valid.');
        redirect('admin/visual-works/edit.php?id=' . $id);
    }

    $visual = array_merge($visual, visual_work_form_data($_POST));
    $errors = validate_visual_work_data($visual, false);

    if ($errors) {
        flash('error', implode(' ', $errors));
    } else {
        try {
            $imagePath = $visual['image'] ?? '';
            $uploaded = uploadImage('image', 'assets/images/visual-works', $imagePath ?: null);
            if ($uploaded) {
                $imagePath = $uploaded;
            }

            execute_query(
                'UPDATE visual_works SET title = ?, category = ?, location = ?, image = ?, caption = ?, is_featured = ?, sort_order = ?, is_active = ? WHERE id = ?',
                [$visual['title'], $visual['category'], $visual['location'], $imagePath, $visual['caption'], $visual['is_featured'], $visual['sort_order'], $visual['is_active'], $id]
            );
            flash('success', 'Visual work berhasil diperbarui.');
            redirect('admin/visual-works/edit.php?id=' . $id);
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
