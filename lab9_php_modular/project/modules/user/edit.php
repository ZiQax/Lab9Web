<?php
error_reporting(E_ALL);
include_once __DIR__ . '/../../config/database.php';
// The connection is declared in the included configuration file.
global $conn;

$errors = [];
$id = $_GET['id'] ?? $_POST['id'] ?? null;
if (!$id || !ctype_digit((string)$id)) {
    setFlash('error', 'ID barang tidak valid.');
    header('Location: ' . baseUrl('index.php?page=dashboard'));
    exit;
}

if (isset($_POST['submit'])) {
    $errors = validasiDataBarang($_POST);
    $file_gambar = $_FILES['file_gambar'] ?? null;
    if ($file_gambar && !in_array($file_gambar['error'], [UPLOAD_ERR_OK, UPLOAD_ERR_NO_FILE], true)) {
        $errors[] = 'Gambar gagal diunggah.';
    }

    if (!$errors) {
        $nama = $_POST['nama'];
        $kategori = $_POST['kategori'];
        $harga_jual = $_POST['harga_jual'];
        $harga_beli = $_POST['harga_beli'];
        $stok = $_POST['stok'];
        $gambar = null;
        if ($file_gambar && $file_gambar['error'] === UPLOAD_ERR_OK) {
            $filename = str_replace(' ', '_', $file_gambar['name']);
            $destination = dirname(__FILE__) . '/gambar/' . $filename;
            if (move_uploaded_file($file_gambar['tmp_name'], $destination)) {
                $gambar = 'gambar/' . $filename;
            } else {
                $errors[] = 'Gambar gagal disimpan.';
            }
        }

        if (!$errors) {
            $sql = 'UPDATE data_barang SET ';
            $sql .= "nama = '{$nama}', kategori = '{$kategori}', ";
            $sql .= "harga_jual = '{$harga_jual}', harga_beli = '{$harga_beli}',
stok = '{$stok}' ";
            if (!empty($gambar))
                $sql .= ", gambar = '{$gambar}' ";
            $sql .= "WHERE id_barang = '{$id}'";
            $result = mysqli_query($conn, $sql);
            header('Location: index.php?page=dashboard');
            exit;
        }
    }
}

$sql = "SELECT * FROM data_barang WHERE id_barang = '{$id}'";
$result = mysqli_query($conn, $sql);
if (!$result) die('Error: Data tidak tersedia');
$data = mysqli_fetch_array($result);
if (!$data) {
    setFlash('error', 'Data barang tidak ditemukan.');
    header('Location: ' . baseUrl('index.php?page=dashboard'));
    exit;
}
$formData = array_merge($data, $_POST);
function is_select($var, $val)
{
    if ($var == $val) return 'selected="selected"';
    return false;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link href="/project/assets/css/style.css" rel="stylesheet" type="text/css" />
    <title>Ubah Barang</title>
</head>

<body>
    <div class="container">
        <h1>Ubah Barang</h1>
        <div class="main">
            <?php if ($errors): ?>
                <ul class="alert-error">
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form method="post" action="index.php?page=user/edit" enctype="multipart/form-data">

                <div class="input">
                    <label>Nama Barang</label>
                    <input type="text" name="nama" value="<?= e($formData['nama']); ?>" required />
                </div>
                <div class="input">
                    <label>Kategori</label>
                    <select name="kategori">
                        <option <?= is_select('Komputer', $formData['kategori']); ?> value="Komputer">Komputer</option>
                        <option <?= is_select('Elektronik', $formData['kategori']); ?> value="Elektronik">Elektronik</option>
                        <option <?= is_select('Hand Phone', $formData['kategori']); ?> value="Hand Phone">Hand Phone</option>
                    </select>
                </div>
                <div class="input">
                    <label>Harga Jual</label>
                    <input type="number" name="harga_jual" min="0" step="any" value="<?= e($formData['harga_jual']); ?>" required />
                </div>
                <div class="input">
                    <label>Harga Beli</label>
                    <input type="number" name="harga_beli" min="0" step="any" value="<?= e($formData['harga_beli']); ?>" required />
                </div>
                <div class="input">
                    <label>Stok</label>
                    <input type="text" name="stok" min="0" step="1" value="<?= e($formData['stok']); ?>"  />
                </div>
                <div class="input">
                    <label>File Gambar</label>
                    <input type="file" name="file_gambar" />
                </div>
                <div class="submit">
                    <input type="hidden" name="id" value="<?php echo
                                                            $data['id_barang']; ?>" />
                    <input type="submit" name="submit" value="Simpan" />
                </div>
            </form>
        </div>
    </div>
</body>

</html>