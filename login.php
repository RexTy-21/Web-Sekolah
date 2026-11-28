<?php

require_once __DIR__ . '/includes/helpers.php';

if (is_admin_logged_in()) {
    redirect('admin/dashboard.php');
}

$error = get_flash('error');
$oldEmail = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $oldEmail = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($oldEmail === '' || !filter_var($oldEmail, FILTER_VALIDATE_EMAIL) || $password === '') {
        $error = 'Email dan password wajib diisi dengan benar.';
    } else {
        $pdo = get_db();
        $stmt = $pdo->prepare('SELECT id, name, email, password FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $oldEmail]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin_user'] = [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
            ];
            redirect('admin/dashboard.php');
        }

        $error = 'Email atau password yang Anda masukkan salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - SMAN 1 MAJALAYA</title>
    <link rel="icon" type="image/png" href="<?= e(base_url('images/logo.png')) ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background-color: #0a1e46; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .login-card { background: white; padding: 40px; border-radius: 10px; width: 100%; max-width: 400px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); }
    </style>
</head>
<body>

    <div class="login-card text-center">
        <img src="<?= e(base_url('images/logo.png')) ?>" alt="Logo SMAN 1 MAJALAYA" width="80" height="80" class="mb-3">
        <h3 class="fw-bold mb-4" style="color: #0a1e46;">Login Admin</h3>

        <?php if ($error): ?>
            <div class="alert alert-danger py-2">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form action="<?= e(base_url('login.php')) ?>" method="POST">
            <?= csrf_field() ?>
            <div class="mb-3 text-start">
                <label class="form-label fw-bold">Email</label>
                <input type="email" name="email" class="form-control" placeholder="admin@sekolah.com" value="<?= e($oldEmail) ?>" required autofocus>
            </div>
            <div class="mb-4 text-start">
                <label class="form-label fw-bold">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 fw-bold py-2">Masuk <i class="fa-solid fa-right-to-bracket ms-2"></i></button>
        </form>
        <a href="<?= e(base_url('index.php')) ?>" class="d-block mt-3 text-muted text-decoration-none small"><i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Beranda</a>
    </div>

</body>
</html>
