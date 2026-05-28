<?php
include 'koneksi.php';

$id = $_GET['id'];

// Ambil nama file gambar dulu sebelum datanya dihapus
$data = mysqli_query($koneksi, "SELECT gambar FROM alat WHERE id_alat='$id'");
$row = mysqli_fetch_array($data);
$gambar_lama = $row['gambar'];

// Hapus file gambar dari folder img (kecuali default.jpg)
if ($gambar_lama != "default.jpg" && file_exists("img/" . $gambar_lama)) {
    unlink("img/" . $gambar_lama);
}

// Baru hapus data dari database
$query = mysqli_query($koneksi, "DELETE FROM alat WHERE id_alat='$id'");

if ($query) {
    echo "<script>alert('Data dan gambar berhasil dihapus!'); window.location='alat.php';</script>";
}
?>