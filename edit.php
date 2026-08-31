<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['role'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM barang WHERE id = $id");
$data = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $lokasi = $_POST['lokasi'];
    $stok = $_POST['stok'];
    
    $query = "UPDATE barang SET nama_barang='$nama', kategori='$kategori', stok='$stok', lokasi_rak='$lokasi' WHERE id=$id";
    
    if (mysqli_query($conn, $query)) {
        header("Location: dashboard.php");
    } else {
        echo "Error update";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Barang</title>
    <link rel="stylesheet" href="style_edit.css">
</head>
<body>  
    <div class="container">
        <div class="form-card">
            <h2 style="margin-bottom: 1.5rem;">Update Data / Stok</h2>
            <div style="margin-bottom: 1rem; padding: 10px; background: #ebf8ff; border-radius: 4px;">
                Kode Barang: <b><?= $data['kode_barang']; ?></b>
            </div>
            <form action="" method="POST">
                <div class="input-group">
                    <label>Nama Barang</label>
                    <input type="text" name="nama" value="<?= $data['nama_barang']; ?>" required>
                </div>
                <div class="input-group">
                    <label>Kategori</label>
                    <select name="kategori" required>
                        <option value="<?= $data['kategori']; ?>" selected><?= $data['kategori']; ?> (Saat Ini)</option>
                        <option value="Elektronik">Elektronik</option>
                        <option value="Material">Material</option>
                        <option value="Pecah Belah">Pecah Belah</option>
                        <option value="Cairan">Cairan/Kimia</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div class="input-group">
                    <label>Lokasi Rak</label>
                    <input type="text" name="lokasi" value="<?= $data['lokasi_rak']; ?>" required>
                </div>
                <div class="input-group">
                    <label>Stok Tersedia</label>
                    <input type="number" name="stok" value="<?= $data['stok']; ?>" required min="0">
                </div>
                <button type="submit" name="update" class="btn btn-primary btn-block">Perbarui Data</button>
                <br><br>
                <a href="dashboard.php" style="display:block; text-align:center; color: #718096;">Kembali</a>
            </form>
        </div>
    </div>
    <script src="script.js"></script>
</body>
</html>