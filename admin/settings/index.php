<?php
require_once __DIR__ . '/../../includes/admin-helpers.php';
requireAdmin();
require_database();

$adminTitle = 'Site Settings';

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

$settings = fetch_one('SELECT * FROM site_settings ORDER BY id LIMIT 1');

if (!$settings) {
    execute_query(
        'INSERT INTO site_settings (site_name, tagline, hero_title, hero_subtitle, hero_description, email, whatsapp, instagram, github, meta_title, meta_description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
        [
            $defaults['site_name'],
            $defaults['tagline'],
            $defaults['hero_title'],
            $defaults['hero_subtitle'],
            $defaults['hero_description'],
            $defaults['email'],
            $defaults['whatsapp'],
            $defaults['instagram'],
            $defaults['github'],
            $defaults['meta_title'],
            $defaults['meta_description'],
        ]
    );
    $settings = fetch_one('SELECT * FROM site_settings ORDER BY id LIMIT 1');
}

$settings = array_merge($defaults, $settings ?: []);

if (is_post()) {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        flash('error', 'CSRF token tidak valid.');
        redirect('admin/settings/index.php');
    }

    $siteName = post_value('site_name');
    $tagline = post_value('tagline');
    $heroTitle = post_value('hero_title');
    $heroSubtitle = post_value('hero_subtitle');
    $heroDescription = post_value('hero_description');
    $email = post_value('email');
    $whatsapp = post_value('whatsapp');
    $instagram = post_value('instagram');
    $github = post_value('github');
    $metaTitle = post_value('meta_title');
    $metaDescription = post_value('meta_description');

    if ($siteName === '' || $heroTitle === '' || $heroSubtitle === '' || $metaTitle === '') {
        flash('error', 'Site name, hero title, hero subtitle, dan meta title wajib diisi.');
        redirect('admin/settings/index.php');
    }

    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash('error', 'Format email belum valid.');
        redirect('admin/settings/index.php');
    }

    try {
        $profileImage = $settings['profile_image'] ?? '';
        $uploadedProfile = uploadImage('profile_image', 'assets/images/profile', $profileImage ?: null);
        if ($uploadedProfile) {
            $profileImage = $uploadedProfile;
        }

        execute_query(
            'UPDATE site_settings SET site_name = ?, tagline = ?, hero_title = ?, hero_subtitle = ?, hero_description = ?, profile_image = ?, email = ?, whatsapp = ?, instagram = ?, github = ?, meta_title = ?, meta_description = ? WHERE id = ?',
            [
                $siteName,
                $tagline,
                $heroTitle,
                $heroSubtitle,
                $heroDescription,
                $profileImage,
                $email,
                $whatsapp,
                $instagram,
                $github,
                $metaTitle,
                $metaDescription,
                (int)$settings['id'],
            ]
        );

        flash('success', 'Site settings berhasil disimpan.');
    } catch (Throwable $exception) {
        flash('error', $exception->getMessage());
    }

    redirect('admin/settings/index.php');
}

include __DIR__ . '/../../includes/admin-header.php';
?>

<form method="post" enctype="multipart/form-data" class="grid gap-6 xl:grid-cols-[1fr_22rem]">
    <?= csrf_field(); ?>

    <section class="admin-card">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-black">Konten Utama</h2>
                <p class="mt-1 text-sm font-semibold text-slate-500">Bagian ini langsung dipakai oleh homepage public.</p>
            </div>
            <a class="admin-btn admin-btn-secondary" href="<?= url('index.php'); ?>" target="_blank">Preview Website</a>
        </div>

        <div class="mt-6 grid gap-4 md:grid-cols-2">
            <label class="admin-label">Site Name
                <input class="admin-input" name="site_name" value="<?= e($settings['site_name']); ?>" maxlength="120" required>
            </label>
            <label class="admin-label">Tagline
                <input class="admin-input" name="tagline" value="<?= e($settings['tagline']); ?>" maxlength="255">
            </label>
            <label class="admin-label md:col-span-2">Hero Title
                <input class="admin-input" name="hero_title" value="<?= e($settings['hero_title']); ?>" maxlength="255" required>
            </label>
            <label class="admin-label md:col-span-2">Hero Subtitle
                <input class="admin-input" name="hero_subtitle" value="<?= e($settings['hero_subtitle']); ?>" maxlength="255" required>
            </label>
            <label class="admin-label md:col-span-2">Hero Description
                <textarea class="admin-textarea" name="hero_description" rows="4"><?= e($settings['hero_description']); ?></textarea>
            </label>
        </div>
    </section>

    <aside class="admin-card">
        <h2 class="text-xl font-black">Foto Profil</h2>
        <div class="mt-4 overflow-hidden rounded-3xl border border-slate-200 bg-[#FFF7E8]">
            <?php if (!empty($settings['profile_image']) && asset_file_exists($settings['profile_image'])): ?>
                <img class="aspect-[4/5] w-full object-cover" src="<?= asset($settings['profile_image']); ?>" alt="Profile preview">
            <?php else: ?>
                <div class="grid aspect-[4/5] place-items-center p-6 text-center">
                    <div>
                        <p class="text-sm font-black uppercase tracking-[0.16em] text-blue-600">Profile Preview</p>
                        <p class="mt-2 text-3xl font-black">RaffxyNest</p>
                        <p class="mt-2 text-sm font-bold text-slate-500">Belum ada gambar. Public akan pakai placeholder branded.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <label class="admin-label mt-4">Upload Foto Baru
            <input class="admin-input" type="file" name="profile_image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
        </label>
        <p class="mt-2 text-xs font-bold leading-5 text-slate-500">JPG, PNG, WEBP. Maksimal 2MB. File lama akan dihapus jika berada di folder upload aman.</p>
    </aside>

    <section class="admin-card xl:col-span-2">
        <h2 class="text-xl font-black">Kontak & SEO</h2>
        <div class="mt-6 grid gap-4 md:grid-cols-2">
            <label class="admin-label">Email
                <input class="admin-input" type="email" name="email" value="<?= e($settings['email']); ?>" maxlength="160">
            </label>
            <label class="admin-label">WhatsApp
                <input class="admin-input" name="whatsapp" value="<?= e($settings['whatsapp']); ?>" maxlength="80">
            </label>
            <label class="admin-label">Instagram
                <input class="admin-input" name="instagram" value="<?= e($settings['instagram']); ?>" maxlength="160">
            </label>
            <label class="admin-label">GitHub
                <input class="admin-input" name="github" value="<?= e($settings['github']); ?>" maxlength="160">
            </label>
            <label class="admin-label md:col-span-2">Meta Title
                <input class="admin-input" name="meta_title" value="<?= e($settings['meta_title']); ?>" maxlength="255" required>
            </label>
            <label class="admin-label md:col-span-2">Meta Description
                <textarea class="admin-textarea" name="meta_description" rows="4"><?= e($settings['meta_description']); ?></textarea>
            </label>
        </div>
        <div class="mt-6 flex flex-wrap gap-3">
            <button class="admin-btn" type="submit">Simpan Settings</button>
            <a class="admin-btn admin-btn-secondary" href="<?= url('admin/dashboard.php'); ?>">Kembali ke Dashboard</a>
        </div>
    </section>
</form>

<?php include __DIR__ . '/../../includes/admin-footer.php'; ?>
