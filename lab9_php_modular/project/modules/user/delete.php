<?php
include_once __DIR__ . '/../../config/database.php';

// The connection is declared in the included configuration file.
global $conn;

$id = $_GET['id'] ?? null;

if (!$id || !ctype_digit((string)$id)) {
    setFlash('error', 'ID barang tidak valid.');
    header('Location: ' . baseUrl('index.php?page=dashboard'));
    exit;
}

$sql = "DELETE FROM data_barang WHERE id_barang = '{$id}'";
if (mysqli_query($conn, $sql) && mysqli_affected_rows($conn) > 0) {
    setFlash('success', 'Data barang berhasil dihapus.');
} else {
    setFlash('error', 'Gagal menghapus data barang.');
}

header('Location: ' . baseUrl('index.php?page=dashboard'));
exit;
?>