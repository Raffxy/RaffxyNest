<?php
require_once __DIR__ . '/../../includes/admin-helpers.php';
requireAdmin();
require_database();

$adminTitle = 'Tambah Project';
$project = [
    'title' => '',
    'slug' => '',
    'category' => '',
    'status' => 'Dalam Pengembangan',
    'project_type' => 'main',
    'year' => date('Y'),
    'short_description' => '',
    'overview' => '',
    'notes' => '',
    'future_plans' => '',
    'demo_url' => '',
    'github_url' => '',
    'thumbnail' => '',
    'is_featured' => 0,
    'is_active' => 1,
    'sort_order' => 0,
    'features_text' => '',
    'tech_stack_text' => '',
];

if (is_post()) {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        flash('error', 'CSRF token tidak valid.');
        redirect('admin/projects/create.php');
    }

    $project = array_merge($project, project_form_data($_POST));
    $errors = validate_project_data($project);

    if ($errors) {
        flash('error', implode(' ', $errors));
    } else {
        try {
            $thumbnail = uploadImage('thumbnail', 'assets/images/projects') ?? '';
            execute_query(
                'INSERT INTO projects (title, slug, category, status, project_type, year, short_description, overview, notes, future_plans, thumbnail, demo_url, github_url, is_featured, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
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
                ]
            );
            $projectId = (int)db()->lastInsertId();
            sync_project_list_table($projectId, 'project_features', 'feature_text', textarea_lines_to_array($project['features_text']));
            sync_project_list_table($projectId, 'project_tech_stacks', 'tech_name', textarea_lines_to_array($project['tech_stack_text']));
            flash('success', 'Project berhasil ditambahkan.');
            redirect('admin/projects/edit.php?id=' . $projectId);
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
