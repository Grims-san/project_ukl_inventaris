<?php
session_start();
include 'koneksi.php';

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("location:login.php");
    exit();
}

// Menangkap kiriman form POST dari modal
if (isset($_POST['submit_kembali'])) {
    $id_pinjam      = $_POST['id_pinjam'];
    $kondisi_barang = $_POST['kondisi_barang']; // Menangkap apakah 'Bagus' atau 'Rusak'
    $tgl_kembali    = date('Y-m-d');

    // Cari data peminjamannya untuk tahu id_alat dan jumlahnya
    $sql_cari = mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id_pinjam = '$id_pinjam'");
    $data = mysqli_fetch_assoc($sql_cari);

    if ($data) {
        $id_alat = $data['id_alat'];
        $jumlah  = $data['jumlah'];

        // Update status peminjaman jadi 'Kembali'
        $update = mysqli_query($koneksi, "UPDATE peminjaman SET status = 'Kembali' WHERE id_pinjam = '$id_pinjam'");

        if ($update) {
            
            // LOGIKA STOK & STATUS UTAMA ALAT
            if ($kondisi_barang == 'Bagus') {
                // Jika bagus, kembalikan stoknya seperti semula
                mysqli_query($koneksi, "UPDATE alat SET stok = stok + $jumlah WHERE id_alat = '$id_alat'");
            } else {
                // Jika rusak, stok tidak kembali, dan status alat di master data otomatis berubah jadi 'Rusak'
                mysqli_query($koneksi, "UPDATE alat SET status = 'Rusak' WHERE id_alat = '$id_alat'");
            }

            // Masukkan data ke tabel pengembalian secara mendetail sesuai kondisi aslinya
            mysqli_query($koneksi, "INSERT INTO pengembalian (id_pinjam, tgl_kembali, kondisi_barang) VALUES ('$id_pinjam', '$tgl_kembali', '$kondisi_barang')");

            echo "<script>alert('Konfirmasi berhasil! Data kondisi ".$kondisi_barang." telah dicatat.'); window.location='data_peminjaman.php';</script>";
            exit();
        }
    }
} else {
    header("location:data_peminjaman.php");
    exit();
}
?>