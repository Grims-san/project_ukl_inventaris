<?php
include 'koneksi.php'; // Tetap pakai koneksi yang sudah kita buat
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Inventaris alat lab</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex min-h-screen border-0 m-0">

#Sidebar Section
    <aside class="w-64 bg-white border-r border-gray-200 fixed h-full z-50">
        <div class="bg-red-600 p-5 text-white text-center font-bold text-lg">
            INVENTARIS ALAT LAB
        </div>
        <nav class="mt-5">
            <a href="dashboard.php" class="block py-3 px-6 text-gray-700 hover:bg-red-600 hover:text-white transition">🏠 Dashboard</a>
            <a href="alat.php" class="block py-3 px-6 bg-red-600 text-white font-semibold">🛠 Inventaris Alat</a>
            <a href="peminjaman.php" class="block py-3 px-6 text-gray-700 hover:bg-red-600 hover:text-white transition">📋 Peminjaman</a>
            <a href="riwayat_peminjaman.php" class="block py-3 px-6 text-gray-700 hover:bg-red-600 hover:text-white transition">📜 Riwayat Peminjaman</a>
            <a href="logout.php" class="block py-3 px-6 text-gray-700 hover:bg-red-600 hover:text-white transition mt-10">🚪 Logout</a>
        </nav>
    </aside>

    <main class="flex-1 ml-64 p-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Daftar Inventaris Alat Lab</h2>
            <a href="tambah_alat.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md shadow-sm transition">
                + Tambah Alat Baru
            </a>
        </div>
        
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <table class="min-w-full leading-normal">
                <thead>
                    <tr class="bg-red-600 text-white text-center text-sm uppercase tracking-wider">
                        <th class="px-5 py-3 border-b-2 border-gray-200">No</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 text-left">Nama Alat</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200">Stok</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200">Status</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700">
                    <?php
                    $no = 1;
                    $query = mysqli_query($koneksi, "SELECT * FROM alat");
                    while($data = mysqli_fetch_array($query)){
                    ?>
                    <tr class="hover:bg-gray-50 text-center border-b border-gray-200">
                        <td class="px-5 py-4"><?php echo $no++; ?></td>
                        <td class="px-5 py-4 text-left font-medium"><?php echo $data['nama_alat']; ?></td>
                        <td class="px-5 py-4"><?php echo $data['stok']; ?></td>
                        <td class="px-5 py-4">
                            <?php if($data['status'] == 'Aman'): ?>
                                <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">Aman</span>
                            <?php else: ?>
                                <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">Rusak</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-4 flex justify-center space-x-2">
                            <a href="edit.php?id=<?php echo $data['id_alat']; ?>" class="bg-yellow-400 hover:bg-yellow-500 text-white text-sm px-3 py-1 rounded">Edit</a>
                            <a href="hapus.php?id=<?php echo $data['id_alat']; ?>" class="bg-red-500 hover:bg-red-600 text-white text-sm px-3 py-1 rounded" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>