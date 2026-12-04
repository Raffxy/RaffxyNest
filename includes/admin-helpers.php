<?php

require_once __DIR__ . '/functions.php';

const PROJECT_STATUSES = ['Sudah Bisa Dipakai', 'Dalam Pengembangan', 'Prototype', 'Butuh Perbaikan', 'Eksperimen', 'Paused'];
const PROJECT_TYPES = ['main' => 'Project Utama', 'lab' => 'Project Lab'];
const IMAGE_TYPES = ['Homepage', 'Dashboard', 'Form', 'Admin Panel', 'Mobile View', 'Feature Preview', 'Screenshot'];
const VISUAL_CATEGORIES = ['Lokomotif', 'Stasiun', 'Livery Spesial', 'Trackside', 'Night Shot', 'Momen'];
const SKILL_CATEGORIES = ['Frontend', 'Backend', 'Tools', 'Photography', 'Exploring'];
const MESSAGE_STATUSES = ['Unread', 'Read', 'Archived'];

function admin_flash_markup(): void
{
    $success = flash('success');
    $error = flash('error');

    if ($success) {
        echo '<div class="admin-alert admin-alert-success">' . e($success) . '</div>';
    }
    if ($error) {
        echo '<div class="admin-alert admin-alert-error">' . e($error) . '</div>';
    }
}

function admin_badge(string $value): string
{
    $class = match ($value) {
        'Sudah Bisa Dipakai', 'Read' => 'bg-emerald-100 text-emerald-700',
        'Dalam Pengembangan', 'Unread' => 'bg-blue-100 text-blue-700',
        'Prototype' => 'bg-yellow-100 text-yellow-800',
        'Butuh Perbaikan', 'Archived' => 'bg-orange-100 text-orange-700',
        'Eksperimen' => 'bg-pink-100 text-pink-700',
        'Paused' => 'bg-slate-100 text-slate-700',
        default => 'bg-slate-100 text-slate-700',
    };

    return '<span class="rounded-full px-3 py-1 text-xs font-black ' . $class . '">' . e($value) . '</span>';
}

function require_database(): void
{
    if (!db_available()) {
        flash('error', 'Database belum tersambung. Import schema.sql dan cek includes/config.php.');
        redirect('admin/login.php');
    }
}

function unique_slug(string $table, string $slug, ?int $ignoreId = null): bool
{
    $sql = "SELECT id FROM {$table} WHERE slug = ?";
    $params = [$slug];
    if ($ignoreId) {
        $sql .= ' AND id != ?';
        $params[] = $ignoreId;
    }

    return fetch_one($sql, $params) === null;
}

function textarea_lines_to_array(string $value): array
{
    return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $value) ?: [])));
}

function sync_project_list_table(int $projectId, string $table, string $column, array $items): void
{
    execute_query("DELETE FROM {$table} WHERE project_id = ?", [$projectId]);
    foreach ($items as $index => $item) {
        execute_query("INSERT INTO {$table} (project_id, {$column}, sort_order) VALUES (?, ?, ?)", [$projectId, $item, $index + 1]);
    }
}

function project_upload_dir_by_slug(string $slug): string
{
    return 'assets/images/projects/' . slugify($slug);
}

function project_form_data(array $source): array
{
    $title = trim((string)($source['title'] ?? ''));
    $slug = trim((string)($source['slug'] ?? ''));
    $slug = $slug !== '' ? slugify($slug) : slugify($title);

    return [
        'title' => $title,
        'slug' => $slug,
        'category' => trim((string)($source['category'] ?? '')),
        'status' => in_array(($source['status'] ?? ''), PROJECT_STATUSES, true) ? $source['status'] : 'Dalam Pengembangan',
        'project_type' => array_key_exists(($source['project_type'] ?? ''), PROJECT_TYPES) ? $source['project_type'] : 'main',
        'year' => trim((string)($source['year'] ?? '')),
        'short_description' => trim((string)($source['short_description'] ?? '')),
        'overview' => trim((string)($source['overview'] ?? '')),
        'notes' => trim((string)($source['notes'] ?? '')),
        'future_plans' => trim((string)($source['future_plans'] ?? '')),
        'demo_url' => trim((string)($source['demo_url'] ?? '')),
        'github_url' => trim((string)($source['github_url'] ?? '')),
        'is_featured' => !empty($source['is_featured']) ? 1 : 0,
        'is_active' => !empty($source['is_active']) ? 1 : 0,
        'sort_order' => (int)($source['sort_order'] ?? 0),
        'features_text' => trim((string)($source['features_text'] ?? '')),
        'tech_stack_text' => trim((string)($source['tech_stack_text'] ?? '')),
    ];
}

function validate_project_data(array $data, ?int $ignoreId = null): array
{
    $errors = [];

    if ($data['title'] === '') {
        $errors[] = 'Judul project wajib diisi.';
    }
    if ($data['slug'] === '') {
        $errors[] = 'Slug wajib diisi.';
    } elseif (!unique_slug('projects', $data['slug'], $ignoreId)) {
        $errors[] = 'Slug sudah dipakai project lain.';
    }
    if ($data['category'] === '') {
        $errors[] = 'Kategori wajib diisi.';
    }
    if ($data['short_description'] === '') {
        $errors[] = 'Deskripsi singkat wajib diisi.';
    }

    foreach (['demo_url', 'github_url'] as $field) {
        if ($data[$field] !== '' && !filter_var($data[$field], FILTER_VALIDATE_URL)) {
            $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' harus berupa URL valid.';
        }
    }

    return $errors;
}

function project_image_form_data(array $source): array
{
    $imageType = $source['image_type'] ?? 'Screenshot';

    return [
        'project_id' => (int)($source['project_id'] ?? 0),
        'caption' => trim((string)($source['caption'] ?? '')),
        'image_type' => in_array($imageType, IMAGE_TYPES, true) ? $imageType : 'Screenshot',
        'sort_order' => (int)($source['sort_order'] ?? 0),
    ];
}

function validate_project_image_data(array $data, bool $imageRequired = false): array
{
    $errors = [];

    if ($data['project_id'] <= 0 || !fetch_one('SELECT id FROM projects WHERE id = ?', [$data['project_id']])) {
        $errors[] = 'Project wajib dipilih.';
    }

    if ($imageRequired && (empty($_FILES['image']) || ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE)) {
        $errors[] = 'Gambar screenshot wajib diupload.';
    }

    return $errors;
}

function visual_work_form_data(array $source): array
{
    $category = $source['category'] ?? 'Lokomotif';

    return [
        'title' => trim((string)($source['title'] ?? '')),
        'category' => in_array($category, VISUAL_CATEGORIES, true) ? $category : 'Lokomotif',
        'location' => trim((string)($source['location'] ?? '')),
        'caption' => trim((string)($source['caption'] ?? '')),
        'is_featured' => !empty($source['is_featured']) ? 1 : 0,
        'is_active' => !empty($source['is_active']) ? 1 : 0,
        'sort_order' => (int)($source['sort_order'] ?? 0),
    ];
}

function validate_visual_work_data(array $data, bool $imageRequired = false): array
{
    $errors = [];

    if ($data['title'] === '') {
        $errors[] = 'Judul visual work wajib diisi.';
    }
    if ($data['caption'] === '') {
        $errors[] = 'Caption wajib diisi.';
    }
    if ($imageRequired && (empty($_FILES['image']) || ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE)) {
        $errors[] = 'Foto visual work wajib diupload.';
    }

    return $errors;
}

function skill_form_data(array $source): array
{
    $category = $source['category'] ?? 'Frontend';

    return [
        'name' => trim((string)($source['name'] ?? '')),
        'category' => in_array($category, SKILL_CATEGORIES, true) ? $category : 'Frontend',
        'level_text' => trim((string)($source['level_text'] ?? '')),
        'sort_order' => (int)($source['sort_order'] ?? 0),
        'is_active' => !empty($source['is_active']) ? 1 : 0,
    ];
}

function validate_skill_data(array $data): array
{
    $errors = [];

    if ($data['name'] === '') {
        $errors[] = 'Nama skill wajib diisi.';
    }

    return $errors;
}

function journey_form_data(array $source): array
{
    return [
        'title' => trim((string)($source['title'] ?? '')),
        'description' => trim((string)($source['description'] ?? '')),
        'period_label' => trim((string)($source['period_label'] ?? '')),
        'sort_order' => (int)($source['sort_order'] ?? 0),
        'is_active' => !empty($source['is_active']) ? 1 : 0,
    ];
}

function validate_journey_data(array $data): array
{
    $errors = [];

    if ($data['title'] === '') {
        $errors[] = 'Judul journey wajib diisi.';
    }
    if ($data['description'] === '') {
        $errors[] = 'Deskripsi journey wajib diisi.';
    }

    return $errors;
}
