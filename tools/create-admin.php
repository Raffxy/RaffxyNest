<?php

require_once __DIR__ . '/../includes/functions.php';

$message = '';
$error = '';

if (is_post()) {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        $error = 'CSRF token tidak valid.';
    } elseif (!db_available()) {
        $error = 'Database belum tersambung. Cek includes/config.php dan pastikan schema sudah di-import.';
    } else {
        $name = post_value('name', 'RaffxyNest Admin');
        $email = post_value('email');
        $password = post_value('password');

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
            $error = 'Email wajib valid dan password minimal 8 karakter.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            execute_query(
                'INSERT INTO admins (name, email, password) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE name = VALUES(name), password = VALUES(password)',
                [$name, $email, $hash]
            );
            $message = 'Admin berhasil dibuat. Hapus file tools/create-admin.php setelah ini.';
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Admin - RaffxyNest</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#FFF7E8] text-slate-900">
    <main class="mx-auto flex min-h-screen max-w-lg items-center px-4 py-12">
        <form method="post" class="w-full rounded-3xl border border-black/10 bg-white p-8 shadow-xl">
            <h1 class="text-3xl font-black">Create Admin</h1>
            <p class="mt-2 text-sm text-slate-500">Tool darurat untuk membuat admin pertama. Hapus file ini setelah admin berhasil dibuat.</p>
            <?php if ($message): ?><div class="mt-5 rounded-2xl bg-emerald-100 p-4 text-sm font-bold text-emerald-800"><?= e($message); ?></div><?php endif; ?>
            <?php if ($error): ?><div class="mt-5 rounded-2xl bg-red-100 p-4 text-sm font-bold text-red-800"><?= e($error); ?></div><?php endif; ?>
            <?= csrf_field(); ?>
            <label class="mt-5 block text-sm font-bold">Nama
                <input class="mt-2 w-full rounded-2xl border border-black/10 px-4 py-3" name="name" value="RaffxyNest Admin">
            </label>
            <label class="mt-4 block text-sm font-bold">Email
                <input class="mt-2 w-full rounded-2xl border border-black/10 px-4 py-3" type="email" name="email" value="admin@raffxynest.local" required>
            </label>
            <label class="mt-4 block text-sm font-bold">Password
                <input class="mt-2 w-full rounded-2xl border border-black/10 px-4 py-3" type="password" name="password" required minlength="8">
            </label>
            <button class="mt-6 rounded-full bg-blue-600 px-5 py-3 text-sm font-black text-white" type="submit">Buat Admin</button>
        </form>
    </main>
</body>
</html>
