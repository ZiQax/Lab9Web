<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/functions.php';
global $conn;

if (isset($_POST['login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Variabel $conn sudah siap dipakai di sini
    $stmt = mysqli_prepare($conn, "SELECT id, nama_lengkap, username, password, role FROM users WHERE username = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user   = mysqli_fetch_assoc($result);

    if ($user && $password === $user['password']) {
        session_regenerate_id(true);
        $_SESSION['is_login']     = true;
        $_SESSION['user_id']      = $user['id'];
        $_SESSION['username']     = $user['username'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
        $_SESSION['role']         = $user['role'];

        setFlash('success', 'Login berhasil. Selamat datang, ' . $user['nama_lengkap'] . '!');
        header('Location: ' . baseUrl('dashboard'));
        exit;
    }

    setFlash('error', 'Username atau password salah.');
    header('Location: ' . baseUrl('auth/login'));
    exit;
}
?>

<h2>Login Pengguna</h2>
<form method="post" action="<?= baseUrl('auth/login'); ?>">
    <div class="input">
        <label>Username</label>
        <input type="text" name="username" required />
    </div>
    <div class="input">
        <label>Password</label>
        <input type="password" name="password" required />
    </div>
    <div class="submit">
        <input type="submit" name="login" value="Masuk" />
    </div>
</form>