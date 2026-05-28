<?php
include "koneksi.php";

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = $_POST['password']; // Simpan apa adanya dulu untuk awal
    $role     = $_POST['role'];

    // Query untuk memasukkan data (C dalam CRUD)
    $query = mysqli_query($conn, "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')");

    if ($query) {
        echo "<script>alert('Pendaftaran Berhasil! Silakan Login.'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('Pendaftaran Gagal. Coba lagi!'); window.location='register.php';</script>";
    }
}
?>