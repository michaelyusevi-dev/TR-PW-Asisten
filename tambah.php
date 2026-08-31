<?php
session_start();
include 'koneksi.php';

if ($_SESSION['role'] != 'admin') { 
    header("Location: dashboard.php"); 
    exit; 
}

if (isset($_POST['submit'])) {
    $kode = $_POST['kode'];
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $lokasi = $_POST['lokasi'];
    $stok = $_POST['stok'];

    $cek_kode = mysqli_query($conn, "SELECT kode_barang FROM barang WHERE kode_barang = '$kode'");
    $cek_nama = mysqli_query($conn, "SELECT nama_barang FROM barang WHERE nama_barang = '$nama'");

    if (mysqli_num_rows($cek_kode) > 0) {
        echo "<script>alert('GAGAL: Kode Barang ($kode) sudah digunakan!'); window.location.href='tambah.php';</script>";
    } 
    elseif (mysqli_num_rows($cek_nama) > 0) {
        echo "<script>alert('GAGAL: Nama Barang ($nama) sudah ada!'); window.location.href='tambah.php';</script>";
    } 
    else {
        $query = "INSERT INTO barang (kode_barang, nama_barang, kategori, stok, lokasi_rak) 
                  VALUES ('$kode', '$nama', '$kategori', '$stok', '$lokasi')";
        
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('BERHASIL: Data disimpan.'); window.location.href='dashboard.php';</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Barang - Gudang</title>
    <link rel="stylesheet" href="style_dashboard.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-brand">GUDANG</div>
        <ul class="sidebar-menu">
            <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="tambah.php" class="active"><i class="fas fa-plus-square"></i> Input Barang</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="top-header">
            <h3>Input Barang Masuk</h3>
            <div class="user-profile">
                <span>Halo, <b><?= ucfirst($_SESSION['role']); ?></b></span>
                <div class="user-icon-circle"><i class="fas fa-user"></i></div>
            </div>
        </div>

        <div class="content-area">
            <div class="card">
                <div class="card-header" style="border-bottom: 1px solid #eee; padding-bottom: 15px; margin-bottom: 20px;">
                    <h4 style="font-size: 1.2rem; color: #2c3e50;">Form Tambah Stok Baru</h4>
                </div>
                
                <form action="" method="POST">
                    <div class="form-group">
                        <label>Kode Barang (SKU)</label>
                        <input type="text" name="kode" required placeholder="Contoh: BRG-001">
                        <small style="color: #e74c3c; font-size: 0.8rem;">*Kode harus unik</small>
                    </div>

                    <div class="form-group">
                        <label>Nama Barang</label>
                        <input type="text" name="nama" required placeholder="Contoh: Laptop Asus ROG">
                    </div>

                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="kategori" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Elektronik">Elektronik</option>
                            <option value="Material">Material</option>
                            <option value="Perkakasan">Perkakasan</option>
                            <option value="Cat">Cat / Cairan</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Lokasi Rak</label>
                        <input type="text" name="lokasi" required placeholder="Contoh: Blok A-1">
                    </div>

                    <div class="form-group">
                        <label>Stok Awal</label>
                        <input type="number" name="stok" required min="1" placeholder="0">
                    </div>

                    <div style="margin-top: 25px; display: flex; gap: 10px;">
                        <button type="submit" name="submit" class="btn btn-success" style="padding: 10px 20px;">
                            <i class="fas fa-save"></i> Simpan Data
                        </button>
                        <a href="dashboard.php" class="btn btn-dark" style="padding: 10px 20px;">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>