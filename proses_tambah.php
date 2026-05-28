<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){
    $nama   = $_POST['nama_alat'];
    $id_kat = $_POST['id_kategori'];
    $stok   = $_POST['stok'];
    $status = $_POST['status'];

    $query = mysqli_query($conn, "INSERT INTO alat (nama_alat, id_kategori, stok, status) 
                                  VALUES ('$nama', '$id_kat', '$stok', '$status')");

  if($query){
    echo "<script>alert('Berhasil!'); window.location='dashboard.php';</script>";
} else {
    // Kode ini akan kasih tahu error aslinya apa
    echo "Errornya adalah: " . mysqli_error($conn); 
}
}
?>