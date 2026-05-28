<?php
session_start();
include 'koneksi.php';

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("location:login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Peminjaman - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex min-h-screen">

    <aside class="w-64 bg-white border-r border-gray-200 fixed h-full z-50">
        <div class="bg-red-600 p-5 text-white text-center font-bold text-lg uppercase">
            INVENTARIS LAB SIJA
        </div>
        <nav class="mt-5">
            <a href="dashboard.php" class="block py-3 px-6 text-gray-700 hover:bg-red-600 hover:text-white transition">🏠 Dashboard</a>
            <a href="alat.php" class="block py-3 px-6 text-gray-700 hover:bg-red-600 hover:text-white transition">🛠 Inventaris Alat</a>
            <a href="data_peminjaman.php" class="block py-3 px-6 text-gray-700 hover:bg-red-600 hover:text-white transition">📋 Peminjaman</a>
            <a href="riwayat_peminjaman.php" class="block py-3 px-6 bg-red-600 text-white font-semibold">📜 Riwayat Peminjaman</a>
            <a href="logout.php" class="block py-3 px-6 text-gray-700 hover:bg-red-600 hover:text-white transition mt-10">🚪 Logout</a>
        </nav>
    </aside>

    <main class="flex-1 ml-64 p-8">
        <header class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">📜 Riwayat / Histori Pengembalian Alat</h1>
            <p class="text-gray-600">Daftar log alat lab sija yang sudah sukses dikembalikan oleh siswa.</p>
        </header>

        <div class="bg-white rounded-2xl shadow-md overflow-hidden border border-gray-100">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="py-4 px-6 text-sm font-bold text-gray-400 uppercase">Nama Siswa</th>
                        <th class="py-4 px-6 text-sm font-bold text-gray-400 uppercase">Nama Alat</th>
                        <th class="py-4 px-6 text-sm font-bold text-gray-400 uppercase text-center">Jumlah</th>
                        <th class="py-4 px-6 text-sm font-bold text-gray-400 uppercase">Tanggal Pinjam</th>
                        <th class="py-4 px-6 text-sm font-bold text-gray-400 uppercase">Tanggal Kembali</th>
                        <th class="py-4 px-6 text-sm font-bold text-gray-400 uppercase text-center">Kondisi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php
                    // Query kompleks JOIN 4 Tabel sekaligus: pengembalian, peminjaman, users, dan alat
                    $sql = "SELECT pengembalian.*, peminjaman.tgl_pinjam, peminjaman.jumlah, users.username, alat.nama_alat 
                            FROM pengembalian 
                            JOIN peminjaman ON pengembalian.id_pinjam = peminjaman.id_pinjam 
                            JOIN users ON peminjaman.id_user = users.id_user 
                            JOIN alat ON peminjaman.id_alat = alat.id_alat 
                            ORDER BY pengembalian.tgl_kembali DESC";
                    
                    $query = mysqli_query($koneksi, $sql);
                    
                    if(mysqli_num_rows($query) > 0) {
                        while($row = mysqli_fetch_array($query)){
                    ?>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="py-4 px-6 font-bold text-gray-800"><?php echo $row['username']; ?></td>
                        <td class="py-4 px-6 text-gray-600"><?php echo $row['nama_alat']; ?></td>
                        <td class="py-4 px-6 text-center font-bold"><?php echo $row['jumlah']; ?></td>
                        <td class="py-4 px-6 text-gray-500"><?php echo date('d M Y', strtotime($row['tgl_pinjam'])); ?></td>
                        <td class="py-4 px-6 text-green-600 font-medium"><?php echo date('d M Y', strtotime($row['tgl_kembali'])); ?></td>
                        <td class="py-4 px-6 text-center">
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-600 uppercase">
                                <?php echo $row['kondisi_barang']; ?>
                            </span>
                        </td>
                    </tr>
                    <?php 
                        } 
                    } else {
                        echo "<tr><td colspan='6' class='py-10 text-center text-gray-400 italic'>Belum ada histori pengembalian...</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>