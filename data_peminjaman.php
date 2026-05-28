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
    <title>Data Peminjaman - Admin</title>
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
            <a href="data_peminjaman.php" class="block py-3 px-6 bg-red-600 text-white font-semibold">📋 Peminjaman</a>
            <a href="riwayat_peminjaman.php" class="block py-3 px-6 text-gray-700 hover:bg-red-600 hover:text-white transition">📜 Riwayat Peminjaman</a>
            <a href="logout.php" class="block py-3 px-6 text-gray-700 hover:bg-red-600 hover:text-white transition mt-10">🚪 Logout</a>
        </nav>
    </aside>

    <main class="flex-1 ml-64 p-8">
        <header class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Daftar Peminjaman Aktif</h1>
            <p class="text-gray-600">Kelola dan konfirmasi pengembalian alat praktikum yang sedang dibawa siswa.</p>
        </header>

        <div class="bg-white rounded-2xl shadow-md overflow-hidden border border-gray-100">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="py-4 px-6 text-sm font-bold text-gray-400 uppercase">Nama Siswa</th>
                        <th class="py-4 px-6 text-sm font-bold text-gray-400 uppercase">Nama Alat</th>
                        <th class="py-4 px-6 text-sm font-bold text-gray-400 uppercase text-center">Jumlah</th>
                        <th class="py-4 px-6 text-sm font-bold text-gray-400 uppercase">Tanggal Pinjam</th>
                        <th class="py-4 px-6 text-sm font-bold text-gray-400 uppercase">Status</th>
                        <th class="py-4 px-6 text-sm font-bold text-gray-400 uppercase text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php
                    $sql = "SELECT peminjaman.*, users.username, alat.nama_alat 
                            FROM peminjaman 
                            JOIN users ON peminjaman.id_user = users.id_user 
                            JOIN alat ON peminjaman.id_alat = alat.id_alat 
                            WHERE UPPER(peminjaman.status) = 'DIPINJAM'
                            ORDER BY peminjaman.tgl_pinjam DESC";
                    
                    $query = mysqli_query($koneksi, $sql);
                    
                    if(mysqli_num_rows($query) > 0) {
                        while($row = mysqli_fetch_array($query)){
                    ?>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="py-4 px-6 font-bold text-gray-800"><?php echo $row['username']; ?></td>
                        <td class="py-4 px-6 text-gray-600"><?php echo $row['nama_alat']; ?></td>
                        <td class="py-4 px-6 text-center font-bold"><?php echo $row['jumlah']; ?></td>
                        <td class="py-4 px-6 text-gray-500"><?php echo date('d M Y', strtotime($row['tgl_pinjam'])); ?></td>
                        <td class="py-4 px-6">
                            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-red-100 text-red-600">
                                <?php echo $row['status']; ?>
                            </span>
                        </td>
                        <td class="py-4 px-6 text-center">
                            <button onclick="bukaModal('<?php echo $row['id_pinjam']; ?>', '<?php echo $row['nama_alat']; ?>', '<?php echo $row['username']; ?>')"
                               class="bg-blue-600 text-white px-4 py-2 rounded-lg text-xs font-bold shadow-md hover:bg-blue-700 transition inline-block">
                                Konfirmasi Kembali
                            </button>
                        </td>
                    </tr>
                    <?php 
                        } 
                    } else {
                        echo "<tr><td colspan='6' class='py-10 text-center text-gray-400 italic'>Tidak ada peminjaman alat yang aktif saat ini.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>

    <div id="modalKembali" class="fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center hidden z-50 animate-fade-in">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6 border border-gray-100">
            <h3 class="text-xl font-bold text-gray-800 mb-2">Pengecekan Kondisi Alat</h3>
            <p class="text-sm text-gray-500 mb-4">Siswa: <span id="modalSiswa" class="font-bold text-gray-700"></span><br>Alat: <span id="modalAlat" class="font-bold text-gray-700"></span></p>
            
            <form action="proses_kembali.php" method="POST">
                <input type="hidden" name="id_pinjam" id="modalIdPinjam">
                
                <label class="block text-sm font-bold text-gray-500 uppercase tracking-wider mb-2">Kondisi Alat Saat Ini:</label>
                <select name="kondisi_barang" class="w-full px-4 py-3 border border-gray-300 rounded-xl bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 font-medium text-gray-800 mb-6">
                    <option value="Bagus">✅ Bagus / Aman </option>
                    <option value="Rusak">❌ Rusak / Cacat</option>
                </select>
                
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="tutupModal()" class="px-5 py-2.5 bg-gray-100 text-gray-600 rounded-xl font-bold text-sm hover:bg-gray-200 transition">Batal</button>
                    <button type="submit" name="submit_kembali" class="px-5 py-2.5 bg-blue-600 text-white rounded-xl font-bold text-sm hover:bg-blue-700 shadow-md transition">Simpan & Selesai</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function bukaModal(id, alat, siswa) {
            document.getElementById('modalIdPinjam').value = id;
            document.getElementById('modalAlat').innerText = alat;
            document.getElementById('modalSiswa').innerText = siswa;
            document.getElementById('modalKembali').classList.remove('hidden');
        }

        function tutupModal() {
            document.getElementById('modalKembali').classList.add('hidden');
        }
    </script>

</body>
</html>