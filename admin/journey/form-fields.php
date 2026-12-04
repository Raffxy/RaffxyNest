<?php $isEdit = !empty($journeyItem['id']); ?>
<section class="admin-card">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-black"><?= $isEdit ? 'Edit Journey' : 'Tambah Journey'; ?></h2>
            <p class="mt-1 text-sm font-semibold text-slate-500">Item ini tampil di timeline Perjalanan Gw pada homepage.</p>
        </div>
        <a class="admin-btn admin-btn-secondary" href="<?= url('admin/journey/index.php'); ?>">Kembali</a>
    </div>

    <div class="mt-6 grid gap-4 md:grid-cols-2">
        <label class="admin-label md:col-span-2">Judul
            <input class="admin-input" name="title" value="<?= e($journeyItem['title'] ?? ''); ?>" maxlength="180" required>
        </label>
        <label class="admin-label">Period Label
            <input class="admin-input" name="period_label" value="<?= e($journeyItem['period_label'] ?? ''); ?>" maxlength="120" placeholder="Awal / Belajar / Project">
        </label>
        <label class="admin-label">Sort Order
            <input class="admin-input" type="number" name="sort_order" value="<?= e((string)($journeyItem['sort_order'] ?? 0)); ?>">
        </label>
        <label class="admin-label md:col-span-2">Deskripsi
            <textarea class="admin-textarea" name="description" rows="5" required><?= e($journeyItem['description'] ?? ''); ?></textarea>
        </label>
        <label class="flex items-center gap-3 rounded-2xl bg-slate-50 p-4 text-sm font-black">
            <input type="checkbox" name="is_active" value="1" <?= checked_value($journeyItem['is_active'] ?? 1); ?>>
            Active
        </label>
    </div>

    <div class="mt-6 flex flex-wrap gap-3">
        <button class="admin-btn" type="submit"><?= $isEdit ? 'Simpan Journey' : 'Tambah Journey'; ?></button>
        <a class="admin-btn admin-btn-secondary" href="<?= url('admin/journey/index.php'); ?>">Kembali ke List</a>
        <a class="admin-btn admin-btn-secondary" href="<?= url('index.php#journey'); ?>" target="_blank">Preview Public</a>
    </div>
</section>
