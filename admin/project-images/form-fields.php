<?php
$isEdit = !empty($image['id']);
$projects = $projects ?? fetch_all('SELECT id, title, slug FROM projects ORDER BY project_type, sort_order, id');
?>
<section class="admin-card">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-black"><?= $isEdit ? 'Edit Screenshot' : 'Tambah Screenshot'; ?></h2>
            <p class="mt-1 text-sm font-semibold text-slate-500">Screenshot ini tampil di detail project dan bisa dibuka lewat lightbox.</p>
        </div>
        <a class="admin-btn admin-btn-secondary" href="<?= url('admin/project-images/index.php'); ?>">Kembali</a>
    </div>

    <div class="mt-6 grid gap-4 md:grid-cols-2">
        <label class="admin-label md:col-span-2">Project
            <select class="admin-select" name="project_id" required>
                <option value="">Pilih project</option>
                <?php foreach ($projects as $project): ?>
                    <option value="<?= e((string)$project['id']); ?>" <?= (int)($image['project_id'] ?? 0) === (int)$project['id'] ? 'selected' : ''; ?>>
                        <?= e($project['title']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label class="admin-label">Image Type
            <select class="admin-select" name="image_type">
                <?php foreach (IMAGE_TYPES as $type): ?>
                    <option value="<?= e($type); ?>" <?= selected_value($image['image_type'] ?? 'Screenshot', $type); ?>><?= e($type); ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label class="admin-label">Sort Order
            <input class="admin-input" type="number" name="sort_order" value="<?= e((string)($image['sort_order'] ?? 0)); ?>">
        </label>
        <label class="admin-label md:col-span-2">Caption
            <input class="admin-input" name="caption" value="<?= e($image['caption'] ?? ''); ?>" maxlength="255">
        </label>
    </div>
</section>

<aside class="admin-card">
    <h2 class="text-xl font-black">File Gambar</h2>
    <div class="mt-4 overflow-hidden rounded-3xl border border-slate-200 bg-[#FFF7E8]">
        <?php if (!empty($image['image']) && asset_file_exists($image['image'])): ?>
            <img class="aspect-video w-full object-cover" src="<?= asset($image['image']); ?>" alt="Screenshot preview">
        <?php else: ?>
            <div class="grid aspect-video place-items-center p-5 text-center">
                <div>
                    <p class="text-xs font-black uppercase tracking-[0.14em] text-blue-600">Screenshot</p>
                    <p class="mt-2 text-2xl font-black">RaffxyNest</p>
                    <p class="mt-1 text-xs font-bold text-slate-500">Belum ada gambar atau file belum tersedia.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
    <label class="admin-label mt-4"><?= $isEdit ? 'Ganti Gambar' : 'Upload Gambar'; ?>
        <input class="admin-input" type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" <?= $isEdit ? '' : 'required'; ?>>
    </label>
    <p class="mt-2 text-xs font-bold leading-5 text-slate-500">JPG, PNG, WEBP. Maksimal 2MB. Saat edit, file lama akan dihapus jika berada di folder aman.</p>
</aside>

<section class="admin-card xl:col-span-2">
    <div class="flex flex-wrap gap-3">
        <button class="admin-btn" type="submit"><?= $isEdit ? 'Simpan Screenshot' : 'Tambah Screenshot'; ?></button>
        <a class="admin-btn admin-btn-secondary" href="<?= url('admin/project-images/index.php'); ?>">Kembali ke List</a>
    </div>
</section>
