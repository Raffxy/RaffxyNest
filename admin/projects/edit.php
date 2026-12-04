<?php
require_once __DIR__ . '/../../includes/admin-helpers.php';
requireAdmin();
require_database();

$id = (int)($_GET['id'] ?? 0);
$row = $id > 0 ? fetch_one('SELECT * FROM projects WHERE id = ?', [$id]) : null;

if (!$row) {
    flash('error', 'Project tidak ditemukan.');
    redirect('admin/projects/index.php');
}

$adminTitle = 'Edit Project';
$project = $row;
$project['features_text'] = implode("\n", array_column(fetch_all('SELECT feature_text FROM project_features WHERE project_id = ? ORDER BY sort_order, id', [$id]), 'feature_text'));
$project['tech_stack_text'] = implode("\n", array_column(fetch_all('SELECT tech_name FROM project_tech_stacks WHERE project_id = ? ORDER BY sort_order, id', [$id]), 'tech_name'));

if (is_post()) {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        flash('error', 'CSRF token tidak valid.');
        redirect('admin/projects/edit.php?id=' . $id);
    }

    $project = array_merge($project, project_form_data($_POST));
    $errors = validate_project_data($project, $id);

    if ($errors) {
        flash('error', implode(' ', $errors));
    } else {
        try {
            $thumbnail = $row['thumbnail'] ?? '';
            $uploaded = uploadImage('thumbnail', 'assets/images/projects', $thumbnail ?: null);
            if ($uploaded) {
                $thumbnail = $uploaded;
            }

            execute_query(
                'UPDATE projects SET title = ?, slug = ?, category = ?, status = ?, project_type = ?, year = ?, short_description = ?, overview = ?, notes = ?, future_plans = ?, thumbnail = ?, demo_url = ?, github_url = ?, is_featured = ?, sort_order = ?, is_active = ? WHERE id = ?',
                [
                    $project['title'],
                    $project['slug'],
                    $project['category'],
                    $project['status'],
                    $project['project_type'],
                    $project['year'],
                    $project['short_description'],
                    $project['overview'],
                    $project['notes'],
                    $project['future_plans'],
                    $thumbnail,
                    $project['demo_url'],
                    $project['github_url'],
                    $project['is_featured'],
                    $project['sort_order'],
                    $project['is_active'],
                    $id,
                ]
            );
            sync_project_list_table($id, 'project_features', 'feature_text', textarea_lines_to_array($project['features_text']));
            sync_project_list_table($id, 'project_tech_stacks', 'tech_name', textarea_lines_to_array($project['tech_stack_text']));
            flash('success', 'Project berhasil diperbarui.');
            redirect('admin/projects/edit.php?id=' . $id);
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
