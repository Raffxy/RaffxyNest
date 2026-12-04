<?php
require_once __DIR__ . '/../includes/admin-helpers.php';

if (isLoggedIn()) {
    redirect('admin/dashboard.php');
}

$error = '';

if (is_post()) {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        $error = 'CSRF token tidak valid.';
    } elseif (!db_available()) {
        $error = 'Database belum tersambung. Import schema.sql dan seed.sql dulu.';
    } else {
        $email = post_value('email');
        $password = post_value('password');
        $admin = fetch_one('SELECT * FROM admins WHERE email = ? LIMIT 1', [$email]);

        if ($admin && password_verify($password, $admin['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int)$admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            flash('success', 'Login berhasil. Selamat datang.');
            redirect('admin/dashboard.php');
        }

        $error = 'Email atau password salah.';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - RaffxyNest</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#FFF7E8] text-slate-900">
    <main class="mx-auto flex min-h-screen max-w-md items-center px-4 py-12">
        <form method="post" class="w-full rounded-[2rem] border border-black/10 bg-white p-8 shadow-xl">
            <div class="grid h-12 w-12 place-items-center rounded-full bg-blue-600 font-black text-white">RN</div>
            <h1 class="mt-5 text-3xl font-black">Login Admin</h1>
            <p class="mt-2 text-sm font-semibold text-slate-500">Kelola konten RaffxyNest dari panel ini.</p>
            <?php if ($error): ?><div class="mt-5 rounded-2xl bg-red-100 p-4 text-sm font-bold text-red-800"><?= e($error); ?></div><?php endif; ?>
            <?= csrf_field(); ?>
            <label class="mt-5 block text-sm font-black">Email
                <input class="mt-2 w-full rounded-2xl border border-black/10 px-4 py-3 font-bold" type="email" name="email" required>
            </label>
            <label class="mt-4 block text-sm font-black">Password
                <input class="mt-2 w-full rounded-2xl border border-black/10 px-4 py-3 font-bold" type="password" name="password" required>
            </label>
            <button class="mt-6 w-full rounded-full bg-blue-600 px-5 py-3 text-sm font-black text-white" type="submit">Masuk</button>
            <a class="mt-4 block text-center text-sm font-bold text-slate-500 hover:text-blue-600" href="<?= url('index.php'); ?>">Kembali ke website</a>
        </form>
    </main>
</body>
</html>
