<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
$stmt->bind_param("ss", $username, $password);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $data = $result->fetch_assoc();
    $_SESSION['username'] = $username;
    $_SESSION['role'] = $data['role'];
    header("Location: dashboard.php");
} else {
    header("Location: index.php?pesan=Akun tidak ditemukan");
}
?>