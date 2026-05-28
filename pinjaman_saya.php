<?php
session_start();
include 'koneksi.php';

//  Proteksi halaman siswa
if (!isset($_SESSION['role']) || $_SESSION['role'] != "siswa") {
    header("location:login.php?pesan=belum_login");
    exit();
}

//Definisikan variabel dengan aman (Gunakan isset sebagai pengaman)
$id_user_login = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : ''; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinjaman Saya - inventaris alat lab</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen border-0 m-0 font-sans">

    <nav class="bg-white shadow-md py-4 px-8 flex justify-between items-center sticky top-0 z-50">
        <h1 class="text-2xl font-bold text-red-600 tracking-tighter">inventaris alat lab <span class="text-gray-400 text-sm font-light">| SMK Telkom Sidoarjo</span></h1>
            <div class="flex items-center gap-6">
                <div class="text-right hidden sm:block">
                    <p class="text-xs text-gray-400 uppercase font-bold">Selamat Datang,</p>
                    <p class="text-sm font-bold text-gray-800"><?php echo $_SESSION['username']; ?></p>
                </div>
                <a href="user.php" class="bg-gray-800 text-white px-4 py-2 rounded-full text-xs font-bold shadow-md hover:bg-gray-700 transition">
                    🏠 Daftar Alat
                </a>
                <a href="logout.php" class="bg-red-600 text-white px-5 py-2 rounded-full text-xs font-bold shadow-md">Logout</a>
            </div>
    </nav>

    <header class="bg-red-600 py-16 px-8 text-white text-center shadow-inner">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-4xl font-extrabold mb-4">Log Pinjaman Saya</h2>
            <p class="text-red-100 text-lg">Pantau status barang laboratorium yang sedang kamu bawa atau yang sudah kembali.</p>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-6 py-12">
        <div class="bg-white rounded-3xl shadow-lg overflow-hidden border border-gray-100 p-6">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="py-4 px-6 text-sm font-bold text-gray-500 uppercase">Nama Alat</th>
                        <th class="py-4 px-6 text-sm font-bold text-gray-500 uppercase text-center">Jumlah</th>
                        <th class="py-4 px-6 text-sm font-bold text-gray-500 uppercase">Tanggal Pinjam</th>
                        <th class="py-4 px-6 text-sm font-bold text-gray-500 uppercase text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php
                    $sql = "SELECT peminjaman.*, alat.nama_alat 
                            FROM peminjaman 
                            JOIN alat ON peminjaman.id_alat = alat.id_alat 
                            WHERE peminjaman.id_user = '$id_user_login'
                            ORDER BY peminjaman.tgl_pinjam DESC";
                    
                    $query = mysqli_query($koneksi, $sql);
                    
                    if(mysqli_num_rows($query) > 0) {
                        while($row = mysqli_fetch_array($query)){
                    ?>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="py-4 px-6 font-bold text-gray-800"><?php echo $row['nama_alat']; ?></td>
                        <td class="py-4 px-6 text-center font-bold text-gray-600"><?php echo $row['jumlah']; ?></td>
                        <td class="py-4 px-6 text-gray-500"><?php echo date('d M Y', strtotime($row['tgl_pinjam'])); ?></td>
                        <td class="py-4 px-6 text-center">
                            <?php if(strtoupper($row['status']) == 'DIPINJAM'): ?>
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-red-100 text-red-600">
                                     Sedang Dipinjam
                                </span>
                            <?php else: ?>
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-green-100 text-green-600">
                                     Sudah Kembali
                                </span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php 
                        } 
                    } else {
                        echo "<tr><td colspan='4' class='py-10 text-center text-gray-400 italic'>Kamu belum pernah meminjam alat apapun...</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>

    <footer class="bg-white py-10 border-t border-gray-100 text-center">
        <p class="text-gray-400 text-sm font-medium">&copy; 2026 inventaris alat lab - SMK Telkom Sidoarjo</p>
    </footer>

</body>
</html>