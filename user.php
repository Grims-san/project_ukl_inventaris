<?php
session_start();
include 'koneksi.php';

// Proteksi halaman siswa
if (!isset($_SESSION['role']) || $_SESSION['role'] != "siswa") {
    header("location:login.php?pesan=belum_login");
    exit();
}

// Definisikan variabel dengan aman (Gunakan isset sebagai pengaman)
$id_user_login = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : ''; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Siswa - inventaris alat lab</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen border-0 m-0 font-sans">

    <nav class="bg-white shadow-md py-4 px-8 flex justify-between items-center sticky top-0 z-50">
        <h1 class="text-2xl font-bold text-red-600 tracking-tighter">inventaris alat lab <span class="text-gray-400 text-sm font-light">| SMK Telkom Sidoarjo</span></h1>
            <div class="flex items-center gap-6"> <div class="text-right hidden sm:block">
                    <p class="text-xs text-gray-400 uppercase font-bold">Selamat Datang,</p>
                    <p class="text-sm font-bold text-gray-800"><?php echo $_SESSION['username']; ?></p>
                </div>
                <a href="pinjaman_saya.php" class="bg-gray-800 text-white px-4 py-2 rounded-full text-xs font-bold shadow-md hover:bg-gray-700 transition">
                    📋 Pinjaman Saya
                </a>
                <a href="logout.php" class="bg-red-600 text-white px-5 py-2 rounded-full text-xs font-bold shadow-md">Logout</a>
            </div>
    </nav>

    <header class="bg-red-600 py-16 px-8 text-white text-center shadow-inner">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-4xl font-extrabold mb-4">Cari & Pinjam Alat Praktikum</h2>
            <p class="text-red-100 text-lg">Kelola kebutuhan belajar kamu di Lab SIJA SMK Telkom Sidoarjo dengan mudah.</p>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-6 py-12">
        <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4">
            <h3 class="text-2xl font-bold text-gray-800">Daftar Alat Tersedia</h3>
            <div class="relative w-full md:w-80">
                <input type="text" placeholder="Cari alat..." 
                       class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-xl shadow-sm focus:outline-none">
                <span class="absolute left-3 top-2.5 text-gray-400">🔍</span>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php
            $query = mysqli_query($koneksi, "SELECT * FROM alat WHERE status = 'Aman'");
            
            if(mysqli_num_rows($query) > 0) {
                while($data = mysqli_fetch_array($query)){
            ?>
                <div class="bg-white rounded-3xl shadow-lg border border-gray-100 p-6">
                    
                    <div class="w-full h-48 bg-gray-100 rounded-2xl overflow-hidden mb-6 flex items-center justify-center shadow-inner">
                        <?php if(!empty($data['gambar']) && file_exists('img/'.$data['gambar'])): ?>
                            <img src="img/<?php echo $data['gambar']; ?>" 
                                 alt="<?php echo $data['nama_alat']; ?>" 
                                 class="w-full h-full object-cover">
                        <?php else: ?>
                            <div class="text-5xl">🛠️</div>
                        <?php endif; ?>
                    </div>

                    <h4 class="text-xl font-bold text-gray-800 mb-2"><?php echo $data['nama_alat']; ?></h4>
                    <div class="flex items-center gap-2 mb-6">
                        <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                        <span class="text-sm text-green-600 font-semibold uppercase tracking-wider">Ready to Use</span>
                    </div>
                    
                    <div class="flex justify-between items-end pt-5 border-t border-gray-100">
                        <div>
                            <p class="text-[10px] text-gray-400 uppercase font-black tracking-widest mb-1">Stock Available</p>
                            <p class="text-2xl font-black text-gray-900"><?php echo $data['stok']; ?> <span class="text-xs font-medium text-gray-400 uppercase">Pcs</span></p>
                        </div>
                        <a href="peminjaman.php?id=<?php echo $data['id_alat']; ?>" 
                           class="bg-gray-900 text-white px-6 py-3 rounded-2xl text-xs font-bold shadow-md">
                            PINJAM
                        </a>
                    </div>
                </div>
            <?php 
                } 
            } else {
                echo "<div class='col-span-full text-center py-20 text-gray-400 font-medium italic'>Alat sedang tidak tersedia...</div>";
            }
            ?>
        </div>
    </main>

    <footer class="bg-white py-10 border-t border-gray-100 text-center">
        <p class="text-gray-400 text-sm font-medium">&copy; 2026 inventaris alat lab - Siswa</p>
    </footer>

</body>
</html>