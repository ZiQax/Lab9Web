<?php

// ==========================================
// A. FUNGSI FORMAT TAMPILAN
// ==========================================

/**
 * Mengamankan output teks agar terhindar dari XSS
 */
function e($text)
{
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

/**
 * Mengubah angka menjadi format mata uang Rupiah
 */
function formatRupiah($angka, $desimal = 0)
{
    return "Rp " . number_format((float)$angka, $desimal, ",", ".");
}

/**
 * Menandai opsi <select> yang terpilih (dipakai di halaman ubah data)
 */
function isSelect($var, $val)
{
    return ($var == $val) ? 'selected="selected"' : '';
}

// ==========================================
// B. FUNGSI VALIDASI UMUM
// ==========================================

/**
 * Mengecek apakah input teks tidak kosong
 */
function wajibDiisi($nilai)
{
    return trim((string)$nilai) !== "";
}

/**
 * Mengecek apakah input berupa angka valid dan >= nilai minimum
 */
function angkaValid($nilai, $min = 0)
{
    return is_numeric($nilai) && (float)$nilai >= $min;
}

/**
 * Mengecek apakah input berupa bilangan bulat positif (cocok untuk stok/NIM/semester)
 */
function bilanganBulatValid($nilai, $min = 1)
{
    return ctype_digit((string)$nilai) && (int)$nilai >= $min;
}

/**
 * Validasi paket untuk form data barang (mengembalikan array pesan error)
 */
function validasiDataBarang($post)
{
    $errors = [];

    if (!wajibDiisi($post['nama'] ?? '')) {
        $errors[] = "Nama barang wajib diisi.";
    }
    if (!wajibDiisi($post['kategori'] ?? '')) {
        $errors[] = "Kategori wajib dipilih.";
    }
    if (!angkaValid($post['harga_beli'] ?? '', 0)) {
        $errors[] = "Harga beli harus berupa angka minimal 0.";
    }
    if (!angkaValid($post['harga_jual'] ?? '', 0)) {
        $errors[] = "Harga jual harus berupa angka minimal 0.";
    }
    if (!bilanganBulatValid($post['stok'] ?? '', 0)) {
        $errors[] = "Stok harus berupa bilangan bulat minimal 0.";
    }

    return $errors;
}

/**
 * Menghasilkan URL dasar proyek secara otomatis agar aset (CSS/gambar)
 * dan link rute tetap valid meskipun URL memiliki banyak segmen.
 */
function baseUrl($path = '')
{
    $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
    $cleanPath = ltrim($path, '/');
    return $scriptDir . ($cleanPath !== '' ? '/' . $cleanPath : '');
}

/**
 * 1. HELPER MENU AKTIF (Active Navigation)
 * Mengembalikan class 'active' jika rute saat ini cocok dengan target rute.
 */
function setActive($targetRoutes, $currentRoute)
{
    $routes = (array) $targetRoutes;
    return in_array($currentRoute, $routes, true) ? 'active' : '';
}

/**
 * 2. HELPER PESAN FLASH CRUD (Sukses & Gagal)
 */
function setFlash($type, $message)
{
    $_SESSION['flash'] = [
        'type'    => $type, // 'success' atau 'error'
        'message' => $message
    ];
}

function showFlash()
{
    if (!isset($_SESSION['flash'])) {
        return;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']); // Hapus agar pesan hanya tampil sekali setelah redirect

    $class = ($flash['type'] === 'success') ? 'alert-success' : 'alert-error';
    $pesan = htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8');

    echo "<div class='alert {$class}'>{$pesan}</div>";
}

/**
 * Cek Login: Mengecek apakah pengguna sudah login (session aktif)
 */
function cekLogin()
{
    if (empty($_SESSION['is_login'])) {
        setFlash('error', 'Akses ditolak. Silakan login terlebih dahulu.');
        header('Location: ' . baseUrl('auth/login'));
        exit;
    }
}