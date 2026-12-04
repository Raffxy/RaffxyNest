<?php $isEdit = !empty($visual['id']); ?>
<section class="admin-card">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-black"><?= $isEdit ? 'Edit Visual Work' : 'Tambah Visual Work'; ?></h2>
            <p class="mt-1 text-sm font-semibold text-slate-500">Foto ini tampil di halaman Visual Works dan bisa dibuka lewat lightbox.</p>
        </div>
        <a class="admin-btn admin-btn-secondary" href="<?= url('admin/visual-works/index.php'); ?>">Kembali</a>
    </div>

    <div class="mt-6 grid gap-4 md:grid-cols-2">
        <label class="admin-label md:col-span-2">Judul
            <input class="admin-input" name="title" value="<?= e($visual['title'] ?? ''); ?>" maxlength="180" required>
        </label>
        <label class="admin-label">Kategori
            <select class="admin-select" name="category">
                <?php foreach (VISUAL_CATEGORIES as $category): ?>
                    <option value="<?= e($category); ?>" <?= selected_value($visual['category'] ?? 'Lokomotif', $category); ?>><?= e($category); ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label class="admin-label">Lokasi
            <input class="admin-input" name="location" value="<?= e($visual['location'] ?? ''); ?>" maxlength="180">
        </label>
        <label class="admin-label">Sort Order
            <input class="admin-input" type="number" name="sort_order" value="<?= e((string)($visual['sort_order'] ?? 0)); ?>">
        </label>
        <div class="grid gap-3 md:grid-cols-2">
            <label class="flex items-center gap-3 rounded-2xl bg-slate-50 p-4 text-sm font-black">
                <input type="checkbox" name="is_featured" value="1" <?= checked_value($visual['is_featured'] ?? 0); ?>>
                Featured
            </label>
            <label class="flex items-center gap-3 rounded-2xl bg-slate-50 p-4 text-sm font-black">
                <input type="checkbox" name="is_active" value="1" <?= checked_value($visual['is_active'] ?? 1); ?>>
                Active
            </label>
        </div>
        <label class="admin-label md:col-span-2">Caption
            <textarea class="admin-textarea" name="caption" rows="5" required><?= e($visual['caption'] ?? ''); ?></textarea>
        </label>
    </div>
</section>

<aside class="admin-card">
    <h2 class="text-xl font-black">Foto</h2>
    <div class="mt-4 overflow-hidden rounded-3xl border border-slate-200 bg-[#FFF7E8]">
        <?php if (!empty($visual['image']) && asset_file_exists($visual['image'])): ?>
            <img class="aspect-[4/3] w-full object-cover" src="<?= asset($visual['image']); ?>" alt="Visual work preview">
        <?php else: ?>
            <div class="grid aspect-[4/3] place-items-center p-5 text-center">
                <div>
                    <p class="text-xs font-black uppercase tracking-[0.14em] text-blue-600">Visual Work</p>
                    <p class="mt-2 text-2xl font-black">RaffxyNest</p>
                    <p class="mt-1 text-xs font-bold text-slate-500">Belum ada foto atau file belum tersedia.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
    <label class="admin-label mt-4"><?= $isEdit ? 'Ganti Foto' : 'Upload Foto'; ?>
        <input class="admin-input" type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" <?= $isEdit ? '' : 'required'; ?>>
    </label>
    <p class="mt-2 text-xs font-bold leading-5 text-slate-500">JPG, PNG, WEBP. Maksimal 2MB. Saat edit, file lama akan dihapus jika berada di folder aman.</p>
</aside>

<section class="admin-card xl:col-span-2">
    <div class="flex flex-wrap gap-3">
        <button class="admin-btn" type="submit"><?= $isEdit ? 'Simpan Visual Work' : 'Tambah Visual Work'; ?></button>
        <a class="admin-btn admin-btn-secondary" href="<?= url('admin/visual-works/index.php'); ?>">Kembali ke List</a>
        <a class="admin-btn admin-btn-secondary" href="<?= url('visual-works.php'); ?>" target="_blank">Preview Public</a>
    </div>
</section>
