<?php
session_start();

// Sesuaikan nama file koneksi di dalam folder config/ (misal: database.php atau koneksi.php)
require_once 'config/database.php';
require_once 'helpers/functions.php';

// Ambil rute bersih dari parameter rewrite ?page=...
$route = trim($_GET['page'] ?? 'home', '/');
if ($route === '') {
    $route = 'home';
}

// Daftar rute yang wajib login sebelum diakses
$protectedRoutes = [
    'dashboard',
    'user/list',
    'user/add',
    'user/edit',
    'user/delete',
];

if (in_array($route, $protectedRoutes, true)) {
    cekLogin();
}

// Pemetaan rute ke file di folder views/ dan modules/
$routesMap = [
    'home'        => 'views/home.php',
    'about'       => 'views/about.php',
    'kontak'      => 'views/kontak.php',
    'dashboard'   => 'views/dashboard.php',
    'auth/login'  => 'modules/auth/login.php',
    'auth/logout' => 'modules/auth/logout.php',
    'user/list'   => 'modules/user/list.php',
    'user/add'    => 'modules/user/add.php',
    'user/edit'   => 'modules/user/edit.php',
    'user/delete' => 'modules/user/delete.php',
];

// Rute aksi proses tanpa layout header/footer
$actionOnlyRoutes = ['auth/logout', 'user/delete'];
if (in_array($route, $actionOnlyRoutes, true)) {
    require $routesMap[$route];
    exit;
}

// Render halaman lengkap
require 'views/header.php';

if (isset($routesMap[$route]) && file_exists($routesMap[$route])) {
    require $routesMap[$route];
} else {
    http_response_code(404);
    require 'views/404.php';
}

require 'views/footer.php';