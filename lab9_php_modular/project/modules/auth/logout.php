<?php
$_SESSION = [];
session_destroy();

session_start();
setFlash('success', 'Anda telah berhasil logout.');
header('Location: ' . baseUrl('auth/login'));
exit;