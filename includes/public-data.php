<?php

require_once __DIR__ . '/functions.php';

function project_accent(array $project): string
{
    $accents = ['blue', 'yellow', 'mint', 'coral'];
    $source = $project['slug'] ?? $project['category'] ?? $project['title'] ?? '';
    return $accents[abs(crc32($source)) % count($accents)];
}

function map_project_row(array $row, bool $withRelations = false): array
{
    $project = [
        'id' => (int)$row['id'],
        'slug' => $row['slug'],
        'name' => $row['title'],
        'title' => $row['title'],
        'category' => $row['category'],
        'group' => $row['project_type'],
        'project_type' => $row['project_type'],
        'status' => $row['status'],
        'year' => $row['year'] ?? '',
        'short_description' => $row['short_description'] ?? '',
        'overview' => $row['overview'] ?? '',
        'note' => $row['notes'] ?? '',
        'notes' => $row['notes'] ?? '',
        'roadmap' => array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $row['future_plans'] ?? '') ?: []))),
        'thumbnail' => $row['thumbnail'] ?? '',
        'demo_url' => $row['demo_url'] ?? '',
        'github_url' => $row['github_url'] ?? '',
        'is_featured' => (int)($row['is_featured'] ?? 0),
        'accent' => project_accent($row),
        'tech_stack' => [],
        'features' => [],
        'screenshots' => [],
        'image_records' => [],
    ];

    if ($withRelations && db_available()) {
        $project['features'] = array_column(fetch_all('SELECT feature_text FROM project_features WHERE project_id = ? ORDER BY sort_order, id', [$project['id']]), 'feature_text');
        $project['tech_stack'] = array_column(fetch_all('SELECT tech_name FROM project_tech_stacks WHERE project_id = ? ORDER BY sort_order, id', [$project['id']]), 'tech_name');
        $project['image_records'] = fetch_all('SELECT * FROM project_images WHERE project_id = ? ORDER BY sort_order, id', [$project['id']]);
        $project['screenshots'] = array_values(array_map(fn ($image) => $image['image'] ?? '', $project['image_records']));
    }

    return $project;
}

function fallback_projects(): array
{
    static $cache = null;

    if ($cache !== null) {
        return $cache;
    }

    require_once __DIR__ . '/../data/projects.php';
    $cache = isset($projects) && is_array($projects) ? $projects : [];
    return $cache;
}

function public_projects(?string $type = null, bool $featured = false): array
{
    if (db_available()) {
        $where = ['is_active = 1'];
        $params = [];

        if ($type) {
            $where[] = 'project_type = ?';
            $params[] = $type;
        }

        if ($featured) {
            $where[] = 'is_featured = 1';
        }

        $rows = fetch_all('SELECT * FROM projects WHERE ' . implode(' AND ', $where) . ' ORDER BY sort_order, id', $params);
        if ($rows) {
            return array_map(fn ($row) => map_project_row($row, true), $rows);
        }
    }

    $projects = fallback_projects();
    if ($type) {
        $projects = array_values(array_filter($projects, fn ($project) => ($project['group'] ?? '') === $type));
    }
    if ($featured) {
        $slugs = ['ppka-simulator', 'sistem-informasi-desa', 'warung-sembako'];
        $projects = array_values(array_filter($projects, fn ($project) => in_array($project['slug'], $slugs, true)));
    }
    return $projects;
}

function public_project_by_slug(string $slug): ?array
{
    if (db_available()) {
        $row = fetch_one('SELECT * FROM projects WHERE slug = ? AND is_active = 1 LIMIT 1', [$slug]);
        if ($row) {
            return map_project_row($row, true);
        }
    }

    require_once __DIR__ . '/../data/projects.php';
    return find_project_by_slug($slug);
}

function public_site_settings(): array
{
    $defaults = [
        'site_name' => 'RaffxyNest',
        'tagline' => 'A personal space for my web projects, ideas, and growth.',
        'hero_title' => 'Halo, gw Rafie.',
        'hero_subtitle' => 'Gw bikin website, sistem, dan karya visual yang punya cerita.',
        'hero_description' => 'A personal space for my web projects, ideas, and growth.',
        'profile_image' => '',
        'email' => 'hello@raffxynest.test',
        'whatsapp' => '+62 800-0000-0000',
        'instagram' => '@raffxynest',
        'github' => 'github.com/raffxynest',
        'meta_title' => 'RaffxyNest - Project, Visual Works, dan Growth',
        'meta_description' => 'RaffxyNest adalah personal portfolio Rafie untuk menampilkan project web development, project lab, visual works perkeretaapian, skill, journey, dan kontak.',
    ];

    if (db_available()) {
        $row = fetch_one('SELECT * FROM site_settings ORDER BY id LIMIT 1');
        if ($row) {
            return array_merge($defaults, $row);
        }
    }

    return $defaults;
}

function public_visual_works(bool $featuredOnly = false): array
{
    if (db_available()) {
        $sql = 'SELECT * FROM visual_works WHERE is_active = 1';
        if ($featuredOnly) {
            $sql .= ' AND is_featured = 1';
        }
        $sql .= ' ORDER BY sort_order, id';
        $rows = fetch_all($sql);
        if ($rows) {
            return $rows;
        }
    }

    static $fallbackVisualWorks = null;
    if ($fallbackVisualWorks === null) {
        require_once __DIR__ . '/../data/visual-works.php';
        $fallbackVisualWorks = isset($visualWorks) && is_array($visualWorks) ? $visualWorks : [];
    }
    return $featuredOnly ? array_slice($fallbackVisualWorks, 0, 4) : $fallbackVisualWorks;
}

function public_visual_categories(): array
{
    return ['Semua', 'Lokomotif', 'Stasiun', 'Livery Spesial', 'Trackside', 'Night Shot', 'Momen'];
}

function public_skills_grouped(): array
{
    if (db_available()) {
        $rows = fetch_all('SELECT * FROM skills WHERE is_active = 1 ORDER BY FIELD(category, "Frontend", "Backend", "Tools", "Photography", "Exploring"), sort_order, id');
        if ($rows) {
            $grouped = [];
            foreach ($rows as $row) {
                $grouped[$row['category']][] = $row['name'];
            }
            return $grouped;
        }
    }

    static $fallbackSkills = null;
    if ($fallbackSkills === null) {
        require_once __DIR__ . '/../data/skills.php';
        $fallbackSkills = isset($skills) && is_array($skills) ? $skills : [];
    }
    return $fallbackSkills;
}

function public_journey(): array
{
    $colors = ['bg-[#FFD166]', 'bg-[#2563EB]', 'bg-[#FF6B6B]', 'bg-[#6EE7B7]'];
    if (db_available()) {
        $rows = fetch_all('SELECT * FROM journey WHERE is_active = 1 ORDER BY sort_order, id');
        if ($rows) {
            return array_map(function ($row) use ($colors) {
                $row['color'] = $colors[((int)$row['sort_order']) % count($colors)];
                return $row;
            }, $rows);
        }
    }

    static $fallbackJourney = null;
    if ($fallbackJourney === null) {
        require_once __DIR__ . '/../data/journey.php';
        $fallbackJourney = isset($journey) && is_array($journey) ? $journey : [];
    }
    return $fallbackJourney;
}

function store_contact_message(array $input): array
{
    $name = trim((string)($input['name'] ?? ''));
    $email = trim((string)($input['email'] ?? ''));
    $message = trim((string)($input['message'] ?? ''));

    if ($name === '' || mb_strlen($name) > 120) {
        return [false, 'Nama wajib diisi dan maksimal 120 karakter.'];
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 160) {
        return [false, 'Email wajib valid.'];
    }
    if ($message === '' || mb_strlen($message) > 5000) {
        return [false, 'Pesan wajib diisi dan maksimal 5000 karakter.'];
    }
    if (!db_available()) {
        return [false, 'Database belum siap. Pesan belum bisa dikirim.'];
    }

    execute_query('INSERT INTO messages (name, email, message, status) VALUES (?, ?, ?, "Unread")', [$name, $email, $message]);
    return [true, 'Pesan berhasil dikirim. Makasih udah menghubungi gw.'];
}
