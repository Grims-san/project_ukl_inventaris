<?php
session_start();
include 'koneksi.php';

// Proteksi agar hanya admin yang bisa masuk
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("location:login.php");
    exit();
}

// Hitung data 
$q_alat     = mysqli_query($koneksi, "SELECT * FROM alat");
$total_alat = mysqli_num_rows($q_alat);

$q_rusak    = mysqli_query($koneksi, "SELECT * FROM alat WHERE status = 'Rusak'");
$total_rusak = mysqli_num_rows($q_rusak);

// BENAR 
$q_pinjam   = mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE UPPER(status) = 'DIPINJAM'");
$total_peminjaman = mysqli_num_rows($q_pinjam);
 
$q_rusak    = mysqli_query($koneksi, "SELECT * FROM alat WHERE status = 'Rusak'");
$total_rusak = mysqli_num_rows($q_rusak);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Inventaris Lab</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex min-h-screen">

    <aside class="w-64 bg-white border-r border-gray-200 fixed h-full z-50">
        <div class="bg-red-600 p-5 text-white text-center font-bold text-lg uppercase">
            INVENTARIS LAB SIJA
        </div>
        <nav class="mt-5">
            <a href="dashboard.php" class="block py-3 px-6 bg-red-600 text-white font-semibold shadow-md">🏠 Dashboard</a>
            <a href="alat.php" class="block py-3 px-6 text-gray-700 hover:bg-red-600 hover:text-white transition">🛠 Inventaris Alat</a>
            <a href="data_peminjaman.php" class="block py-3 px-6 text-gray-700 hover:bg-red-600 hover:text-white transition">📋 Peminjaman</a>
            <a href="riwayat_peminjaman.php" class="block py-3 px-6 text-gray-700 hover:bg-red-600 hover:text-white transition">📜 Riwayat Peminjaman</a>
            <a href="logout.php" class="block py-3 px-6 text-gray-700 hover:bg-red-600 hover:text-white transition mt-10">🚪 Logout</a>
        </nav>
    </aside>

    <main class="flex-1 ml-64 p-8">
        <header class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Selamat Datang, Admin!</h1>
            <p class="text-gray-600">Pantau kondisi lab kamu hari ini.</p>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-lg shadow-md border-l-4">
                <div class="text-gray-500 text-sm font-semibold uppercase">Total alat</div>
                <div class="text-3xl font-bold text-gray-800"><?php echo $total_alat; ?></div>
                <div class="text-blue-500 text-xs mt-2 font-medium">Data Alat Terdaftar</div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md border-l-4">
                <div class="text-gray-500 text-sm font-semibold uppercase">Alat Rusak</div>
                <div class="text-3xl font-bold text-gray-800"><?php echo $total_rusak; ?></div>
                <div class="text-red-600 text-xs mt-2 font-medium">Perlu Perbaikan Segera</div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md border-l-4">
                <div class="text-gray-500 text-sm font-semibold uppercase">Peminjaman Aktif</div>
                <div class="text-3xl font-bold text-gray-800"><?php echo $total_peminjaman; ?></div>
                <div class="text-green-500 text-xs mt-2 font-medium">Sedang Membawa Alat</div>
            </div>
             <div class="bg-white p-6 rounded-lg shadow-md border-l-4">
                <div class="text-gray-500 text-sm font-semibold uppercase">Total alat yang aman</div>
                <div class="text-3xl font-bold text-gray-800"><?php echo $total_aman; ?></div>
                <div class="text-blue-500 text-xs mt-2 font-medium">Data Alat Aman
            </div>
        </div>

        <div class="mt-10 bg-white p-8 rounded-lg shadow-md">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Informasi Sistem</h3>
            <p class="text-gray-600 leading-relaxed">
                Ini adalah dashboard utama Inventaris Lab untuk mengelola peralatan di Lab SMK Telkom Sidoarjo. 
                Gunakan menu di samping untuk mengupdate data stok, memproses persetujuan pengembalian barang, atau melihat histori rekam jejak peminjaman log alat.
            </p>
        </div>
    </main>
</body>
</html>