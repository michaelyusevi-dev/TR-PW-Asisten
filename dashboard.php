<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['role'])) { header("Location: index.php"); exit; }
$role = $_SESSION['role'];

$query = "SELECT * FROM barang ORDER BY lokasi_rak ASC";
$result = mysqli_query($conn, $query);

$sql_count = mysqli_query($conn, "SELECT COUNT(*) as total FROM barang");
$data_count = mysqli_fetch_assoc($sql_count);
$total_barang = $data_count['total'];

$sql_stok = mysqli_query($conn, "SELECT SUM(stok) as total_stok FROM barang");
$data_stok = mysqli_fetch_assoc($sql_stok);
$total_fisik = $data_stok['total_stok'] ? $data_stok['total_stok'] : 0;

$sql_low = mysqli_query($conn, "SELECT COUNT(*) as low FROM barang WHERE stok < 10");
$data_low = mysqli_fetch_assoc($sql_low);
$stok_nipis = $data_low['low'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Gudang</title>
    <link rel="stylesheet" href="style_dashboard.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-warehouse"></i> GUDANG
        </div>
        <ul class="sidebar-menu">
            <li>
                <a href="dashboard.php" class="active">
                    <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
                </a>
            </li>
            <?php if ($role == 'admin'): ?>
            <li>
                <a href="tambah.php">
                    <i class="fas fa-plus-square"></i> <span>Input Barang</span>
                </a>
            </li>
            <?php endif; ?>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="top-header">
            <h3>Ariya Gudang</h3>
            <div class="user-profile">
                <span>Halo, <b><?= ucfirst($role); ?></b></span>
                <div class="user-icon-circle">
                    <i class="fas fa-user"></i>
                </div>
            </div>
        </div>

        <div class="content-wrapper">
            
            <div class="stats-grid">
                <div class="stat-card blue">
                    <div class="stat-icon"><i class="fas fa-boxes"></i></div>
                    <div class="stat-info">
                        <h4><?= $total_barang; ?></h4>
                        <p>Jenis Barang</p>
                    </div>
                </div>
                <div class="stat-card green">
                    <div class="stat-icon"><i class="fas fa-layer-group"></i></div>
                    <div class="stat-info">
                        <h4><?= $total_fisik; ?></h4>
                        <p>Total Stok Fisik</p>
                    </div>
                </div>
                <div class="stat-card red">
                    <div class="stat-icon"><i class="fas fa-exclamation-triangle"></i></div>
                    <div class="stat-info">
                        <h4><?= $stok_nipis; ?></h4>
                        <p>Stok Menipis (<10)</p>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h4>Data Inventaris Barang</h4>
                    
                    <div style="display: flex; gap: 10px;">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" id="searchInput" onkeyup="searchTable()" placeholder="Cari barang...">
                        </div>
                    </div>
                </div>

                <table id="barangTable">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($result) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td data-label="Kode"><b><?= $row['kode_barang']; ?></b></td>
                                <td data-label="Nama"><?= $row['nama_barang']; ?></td>
                                <td data-label="Kategori"><?= $row['kategori']; ?></td>
                                <td data-label="Lokasi"><?= $row['lokasi_rak']; ?></td>
                                <td data-label="Stok">
                                    <?php if($row['stok'] < 10): ?>
                                        <span class="low-stock">
                                            <i class="fas fa-exclamation-circle"></i> <?= $row['stok']; ?>
                                        </span>
                                    <?php else: ?>
                                        <?= $row['stok']; ?> Unit
                                    <?php endif; ?>
                                </td>
                                <td data-label="Aksi">
                                    <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-edit">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>

                                    <?php if ($role == 'admin'): ?>
                                    <a href="javascript:void(0);" onclick="if(confirm('Yakin hapus?')) window.location.href='hapus.php?id=<?= $row['id']; ?>'" class="btn btn-delete">
                                        <i class="fas fa-trash"></i> Hapus
                                    </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="6" style="text-align: center;">Data kosong.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>