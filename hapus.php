<?php
session_start();
include 'koneksi.php';

if ($_SESSION['role'] != 'admin') {
    echo "<script>alert('Akses Ditolak! Hanya Kepala Gudang yang bisa menghapus.'); window.location='dashboard.php';</script>";
    exit;
}

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM barang WHERE id = $id");
header("Location: dashboard.php");
?>