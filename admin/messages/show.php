<?php
require_once __DIR__ . '/../../includes/admin-helpers.php';
requireAdmin();
require_database();

$id = (int)($_GET['id'] ?? 0);
$message = $id > 0 ? fetch_one('SELECT * FROM messages WHERE id = ?', [$id]) : null;

if (!$message) {
    flash('error', 'Pesan tidak ditemukan.');
    redirect('admin/messages/index.php');
}

if ($message['status'] === 'Unread') {
    execute_query('UPDATE messages SET status = "Read" WHERE id = ?', [$id]);
    $message['status'] = 'Read';
}

$adminTitle = 'Detail Pesan';
include __DIR__ . '/../../includes/admin-header.php';
?>

<section class="grid gap-6 xl:grid-cols-[1fr_20rem]">
    <article class="admin-card">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <p class="text-sm font-black uppercase tracking-[0.16em] text-blue-600">Pesan Contact</p>
                <h2 class="mt-2 text-3xl font-black"><?= e($message['name']); ?></h2>
                <p class="mt-1 text-sm font-bold text-slate-500"><?= e($message['email']); ?></p>
            </div>
            <?= admin_badge($message['status']); ?>
        </div>

        <div class="mt-6 rounded-3xl bg-slate-50 p-6">
            <p class="whitespace-pre-wrap text-base font-semibold leading-8 text-slate-700"><?= e($message['message']); ?></p>
        </div>
    </article>

    <aside class="admin-card">
        <h2 class="text-xl font-black">Aksi</h2>
        <p class="mt-2 text-sm font-semibold text-slate-500">Diterima pada <?= e($message['created_at']); ?></p>

        <div class="mt-6 grid gap-3">
            <form method="post" action="<?= url('admin/messages/status.php'); ?>">
                <?= csrf_field(); ?>
                <input type="hidden" name="id" value="<?= e((string)$message['id']); ?>">
                <input type="hidden" name="status" value="Read">
                <button class="admin-btn w-full justify-center" type="submit">Tandai Read</button>
            </form>
            <form method="post" action="<?= url('admin/messages/status.php'); ?>">
                <?= csrf_field(); ?>
                <input type="hidden" name="id" value="<?= e((string)$message['id']); ?>">
                <input type="hidden" name="status" value="Archived">
                <button class="admin-btn admin-btn-secondary w-full justify-center" type="submit">Archive</button>
            </form>
            <form method="post" action="<?= url('admin/messages/delete.php'); ?>" data-confirm="Yakin mau menghapus pesan ini?">
                <?= csrf_field(); ?>
                <input type="hidden" name="id" value="<?= e((string)$message['id']); ?>">
                <button class="admin-btn admin-btn-danger w-full justify-center" type="submit">Delete</button>
            </form>
            <a class="admin-btn admin-btn-secondary justify-center" href="<?= url('admin/messages/index.php'); ?>">Kembali</a>
        </div>
    </aside>
</section>

<?php include __DIR__ . '/../../includes/admin-footer.php'; ?>
