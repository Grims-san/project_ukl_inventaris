<?php
session_start();
include 'koneksi.php';

// Proteksi halaman
if (!isset($_SESSION['role']) || $_SESSION['role'] != "siswa") {
    header("location:login.php?pesan=belum_login");
    exit();
}

// Ambil ID Alat dari URL
if (isset($_GET['id'])) {
    $id_alat = $_GET['id'];
    $query = mysqli_query($koneksi, "SELECT * FROM alat WHERE id_alat = '$id_alat'");
    $data = mysqli_fetch_array($query);

    if (!$data || $data['stok'] <= 0) {
        echo "<script>alert('Alat tidak tersedia atau stok habis!'); window.location='user.php';</script>";
        exit();
    }
} else {
    header("location:user.php");
    exit();
}

// Logika Proses Simpan Pinjam
if (isset($_POST['pinjam'])) {
    $id_user = $_SESSION['id_user']; 
    $tgl_pinjam = date('Y-m-d');
    $jumlah = $_POST['jumlah'];

    if ($jumlah > $data['stok']) {
        echo "<script>alert('Jumlah pinjam melebihi stok!');</script>";
    } else {
        $query_pinjam = mysqli_query($koneksi, "INSERT INTO peminjaman (id_user, id_alat, jumlah, tgl_pinjam, status) 
                         VALUES ('$id_user', '$id_alat', '$jumlah', '$tgl_pinjam', 'Dipinjam')");

        // Kurangi stok alat
        $stok_baru = $data['stok'] - $jumlah;
        mysqli_query($koneksi, "UPDATE alat SET stok = '$stok_baru' WHERE id_alat = '$id_alat'");

        if ($query_pinjam) {
            echo "<script>alert('Peminjaman berhasil!'); window.location='user.php';</script>";
        } else {
            echo "Error: " . mysqli_error($koneksi);
        }
    }
} // <--- KURUNG TUTUP UNTUK ISSET POST PINJAM
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Pinjam Alat - TOLNESIA</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-6">

    <div class="bg-white w-full max-w-2xl rounded-3xl shadow-xl overflow-hidden flex flex-col md:flex-row border border-gray-100">
        
        <div class="md:w-1/2 bg-gray-100 p-8 flex flex-col items-center justify-center text-center">
            <h3 class="text-sm font-black text-red-600 uppercase tracking-widest mb-4">Konfirmasi Pinjam</h3>
            <div class="w-40 h-40 bg-white rounded-2xl shadow-md overflow-hidden mb-4 flex items-center justify-center">
                <?php if(!empty($data['gambar']) && file_exists('img/'.$data['gambar'])): ?>
                    <img src="img/<?php echo $data['gambar']; ?>" class="w-full h-full object-cover">
                <?php else: ?>
                    <span class="text-6xl">🛠️</span>
                <?php endif; ?>
            </div>
            <h2 class="text-2xl font-bold text-gray-800"><?php echo $data['nama_alat']; ?></h2>
            <p class="text-gray-500 text-sm mt-2">Tersedia: <span class="font-bold text-gray-800"><?php echo $data['stok']; ?> Pcs</span></p>
        </div>

        <div class="md:w-1/2 p-8">
            <form method="POST" class="space-y-6">
                <div>
                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Nama Peminjam</label>
                    <input type="text" value="<?php echo $_SESSION['username']; ?>" disabled 
                           class="w-full bg-gray-50 px-4 py-3 rounded-xl border border-gray-200 font-bold text-gray-500 cursor-not-allowed">
                </div>

                <div>
                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Jumlah Pinjam</label>
                    <input type="number" name="jumlah" min="1" max="<?php echo $data['stok']; ?>" value="1" required 
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 shadow-sm focus:ring-2 focus:ring-red-500 focus:outline-none font-bold text-gray-800">
                </div>

                <div class="pt-4 space-y-3">
                    <button type="submit" name="pinjam" 
                            class="w-full bg-red-600 text-white font-black py-4 rounded-2xl shadow-lg hover:bg-red-700 transition-colors uppercase tracking-widest text-xs">
                        Konfirmasi Pinjam
                    </button>
                    <a href="user.php" class="block text-center text-xs font-bold text-gray-400 hover:text-gray-600 uppercase tracking-widest">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>