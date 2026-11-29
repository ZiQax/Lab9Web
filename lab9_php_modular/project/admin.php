<?php
require_once 'config/database.php'; // Sesuaikan dengan nama file koneksi di folder config/
global $conn;

$nama     = 'Administrator';
$username = 'admin';
$password = password_hash('admin123', PASSWORD_DEFAULT);
$role     = 'admin';

$stmt = mysqli_prepare($conn, "INSERT INTO users (nama_lengkap, username, password, role) VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "ssss", $nama, $username, $password, $role);

if (mysqli_stmt_execute($stmt)) {
    echo "Akun admin berhasil dibuat! (Username: <b>admin</b> | Password: <b>admin123</b>)<br>";
    echo "Silakan hapus file <code>setup_admin.php</code> ini setelah dijalankan.";
} else {
    echo "Gagal membuat akun: " . mysqli_error($conn);
}