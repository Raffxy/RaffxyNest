<?php $isEdit = !empty($skill['id']); ?>
<section class="admin-card">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-black"><?= $isEdit ? 'Edit Skill' : 'Tambah Skill'; ?></h2>
            <p class="mt-1 text-sm font-semibold text-slate-500">Skill ini tampil di section Skills homepage.</p>
        </div>
        <a class="admin-btn admin-btn-secondary" href="<?= url('admin/skills/index.php'); ?>">Kembali</a>
    </div>

    <div class="mt-6 grid gap-4 md:grid-cols-2">
        <label class="admin-label md:col-span-2">Nama Skill
            <input class="admin-input" name="name" value="<?= e($skill['name'] ?? ''); ?>" maxlength="120" required>
        </label>
        <label class="admin-label">Kategori
            <select class="admin-select" name="category">
                <?php foreach (SKILL_CATEGORIES as $category): ?>
                    <option value="<?= e($category); ?>" <?= selected_value($skill['category'] ?? 'Frontend', $category); ?>><?= e($category); ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label class="admin-label">Level Text
            <input class="admin-input" name="level_text" value="<?= e($skill['level_text'] ?? ''); ?>" maxlength="80" placeholder="Sering dipakai / Eksplorasi">
        </label>
        <label class="admin-label">Sort Order
            <input class="admin-input" type="number" name="sort_order" value="<?= e((string)($skill['sort_order'] ?? 0)); ?>">
        </label>
        <label class="flex items-center gap-3 rounded-2xl bg-slate-50 p-4 text-sm font-black">
            <input type="checkbox" name="is_active" value="1" <?= checked_value($skill['is_active'] ?? 1); ?>>
            Active
        </label>
    </div>

    <div class="mt-6 flex flex-wrap gap-3">
        <button class="admin-btn" type="submit"><?= $isEdit ? 'Simpan Skill' : 'Tambah Skill'; ?></button>
        <a class="admin-btn admin-btn-secondary" href="<?= url('admin/skills/index.php'); ?>">Kembali ke List</a>
        <a class="admin-btn admin-btn-secondary" href="<?= url('index.php#skills'); ?>" target="_blank">Preview Public</a>
    </div>
</section>
