<?php
$isEdit = !empty($project['id']);
?>
<section class="admin-card">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-black"><?= $isEdit ? 'Detail Project' : 'Project Baru'; ?></h2>
            <p class="mt-1 text-sm font-semibold text-slate-500">Isi konten utama project yang tampil di public website.</p>
        </div>
        <a class="admin-btn admin-btn-secondary" href="<?= url('admin/projects/index.php'); ?>">Kembali</a>
    </div>

    <div class="mt-6 grid gap-4 md:grid-cols-2">
        <label class="admin-label md:col-span-2">Judul Project
            <input class="admin-input" name="title" value="<?= e($project['title'] ?? ''); ?>" maxlength="180" required>
        </label>
        <label class="admin-label">Slug
            <input class="admin-input" name="slug" value="<?= e($project['slug'] ?? ''); ?>" maxlength="200" placeholder="auto dari judul kalau kosong">
        </label>
        <label class="admin-label">Kategori
            <input class="admin-input" name="category" value="<?= e($project['category'] ?? ''); ?>" maxlength="120" required>
        </label>
        <label class="admin-label">Status
            <select class="admin-select" name="status">
                <?php foreach (PROJECT_STATUSES as $status): ?>
                    <option value="<?= e($status); ?>" <?= selected_value($project['status'] ?? '', $status); ?>><?= e($status); ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label class="admin-label">Tipe Project
            <select class="admin-select" name="project_type">
                <?php foreach (PROJECT_TYPES as $key => $label): ?>
                    <option value="<?= e($key); ?>" <?= selected_value($project['project_type'] ?? '', $key); ?>><?= e($label); ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label class="admin-label">Tahun
            <input class="admin-input" name="year" value="<?= e($project['year'] ?? ''); ?>" maxlength="20">
        </label>
        <label class="admin-label">Sort Order
            <input class="admin-input" type="number" name="sort_order" value="<?= e((string)($project['sort_order'] ?? 0)); ?>">
        </label>
        <label class="admin-label md:col-span-2">Deskripsi Singkat
            <textarea class="admin-textarea" name="short_description" rows="3" required><?= e($project['short_description'] ?? ''); ?></textarea>
        </label>
        <label class="admin-label md:col-span-2">Overview
            <textarea class="admin-textarea" name="overview" rows="4"><?= e($project['overview'] ?? ''); ?></textarea>
        </label>
        <label class="admin-label md:col-span-2">Catatan Project
            <textarea class="admin-textarea" name="notes" rows="4"><?= e($project['notes'] ?? ''); ?></textarea>
        </label>
        <label class="admin-label md:col-span-2">Rencana Pengembangan
            <textarea class="admin-textarea" name="future_plans" rows="4" placeholder="Satu rencana per baris"><?= e($project['future_plans'] ?? ''); ?></textarea>
        </label>
        <label class="admin-label">Demo URL
            <input class="admin-input" type="url" name="demo_url" value="<?= e($project['demo_url'] ?? ''); ?>">
        </label>
        <label class="admin-label">GitHub URL
            <input class="admin-input" type="url" name="github_url" value="<?= e($project['github_url'] ?? ''); ?>">
        </label>
        <label class="flex items-center gap-3 rounded-2xl bg-slate-50 p-4 text-sm font-black">
            <input type="checkbox" name="is_featured" value="1" <?= checked_value($project['is_featured'] ?? 0); ?>>
            Featured
        </label>
        <label class="flex items-center gap-3 rounded-2xl bg-slate-50 p-4 text-sm font-black">
            <input type="checkbox" name="is_active" value="1" <?= checked_value($project['is_active'] ?? 1); ?>>
            Active
        </label>
    </div>
</section>

<aside class="admin-card">
    <h2 class="text-xl font-black">Thumbnail</h2>
    <div class="mt-4 overflow-hidden rounded-3xl border border-slate-200 bg-[#FFF7E8]">
        <?php if (!empty($project['thumbnail']) && asset_file_exists($project['thumbnail'])): ?>
            <img class="aspect-video w-full object-cover" src="<?= asset($project['thumbnail']); ?>" alt="Thumbnail <?= e($project['title'] ?? 'Project'); ?>">
        <?php else: ?>
            <div class="grid aspect-video place-items-center p-5 text-center">
                <div>
                    <p class="text-xs font-black uppercase tracking-[0.14em] text-blue-600">Project Preview</p>
                    <p class="mt-2 text-2xl font-black"><?= e($project['title'] ?: 'RaffxyNest'); ?></p>
                    <p class="mt-1 text-xs font-bold text-slate-500">Placeholder public akan tampil jika gambar kosong.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
    <label class="admin-label mt-4">Upload Thumbnail
        <input class="admin-input" type="file" name="thumbnail" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
    </label>
    <p class="mt-2 text-xs font-bold leading-5 text-slate-500">JPG, PNG, WEBP. Maksimal 2MB.</p>
</aside>

<section class="admin-card xl:col-span-2">
    <h2 class="text-xl font-black">Fitur & Tech Stack</h2>
    <p class="mt-1 text-sm font-semibold text-slate-500">Tulis satu item per baris. Data ini tampil di detail project.</p>
    <div class="mt-6 grid gap-4 md:grid-cols-2">
        <label class="admin-label">Fitur Utama
            <textarea class="admin-textarea" name="features_text" rows="9" placeholder="Simulasi pergerakan kereta&#10;Sistem sinyal"><?= e($project['features_text'] ?? ''); ?></textarea>
        </label>
        <label class="admin-label">Tech Stack
            <textarea class="admin-textarea" name="tech_stack_text" rows="9" placeholder="PHP Native&#10;MySQL&#10;JavaScript"><?= e($project['tech_stack_text'] ?? ''); ?></textarea>
        </label>
    </div>
    <div class="mt-6 flex flex-wrap gap-3">
        <button class="admin-btn" type="submit"><?= $isEdit ? 'Simpan Perubahan' : 'Tambah Project'; ?></button>
        <a class="admin-btn admin-btn-secondary" href="<?= url('admin/projects/index.php'); ?>">Kembali ke List</a>
        <?php if ($isEdit): ?>
            <a class="admin-btn admin-btn-secondary" href="<?= url('projects.php?slug=' . ($project['slug'] ?? '')); ?>" target="_blank">Preview Public</a>
        <?php endif; ?>
    </div>
</section>
