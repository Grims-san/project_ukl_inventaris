<?php
session_start();
include 'koneksi.php';

// 1. Ambil ID dari URL
$id = $_GET['id'];

// 2. Ambil data alat lama untuk ditampilkan di form dan pengecekan gambar
$query = mysqli_query($koneksi, "SELECT * FROM alat WHERE id_alat = '$id'");
$data = mysqli_fetch_array($query);
$gambar_lama_db = $data['gambar']; // Simpan nama file lama

// 3. Logika Update saat tombol Simpan ditekan
if (isset($_POST['update'])) {
    $nama = $_POST['nama_alat'];
    $stok = $_POST['stok'];
    $status = $_POST['status'];

    $gambar_baru = $_FILES['gambar']['name'];

    if ($gambar_baru != "") {
        // JIKA ADA UPLOAD GAMBAR BARU
        $ekstensi = strtolower(pathinfo($gambar_baru, PATHINFO_EXTENSION));
        $nama_file_baru = uniqid() . '.' . $ekstensi;
        
        // Hapus foto lama dari folder (kecuali default) agar tidak menumpuk
        if ($gambar_lama_db != "default.jpg" && file_exists("img/" . $gambar_lama_db)) {
            unlink("img/" . $gambar_lama_db);
        }
        
        move_uploaded_file($_FILES['gambar']['tmp_name'], 'img/' . $nama_file_baru);
        $gambar_final = $nama_file_baru;
    } else {
        // JIKA TIDAK UPLOAD GAMBAR, tetap pakai yang lama
        $gambar_final = $gambar_lama_db;
    }

    // Eksekusi UPDATE (Cukup satu kali query saja)
    $update = mysqli_query($koneksi, "UPDATE alat SET 
        nama_alat='$nama', 
        stok='$stok', 
        status='$status', 
        gambar='$gambar_final' 
        WHERE id_alat='$id'");

    if ($update) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='alat.php';</script>";
    } else {
        echo "Gagal memperbarui data: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Alat - TOLNESIA</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-6">
    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-lg border-t-8 border-red-600">
        <h3 class="text-2xl font-bold text-gray-800 mb-2">Edit Data Alat Lab</h3>
        <p class="text-gray-400 text-sm mb-6">Perbarui informasi barang di sistem inventaris alat lab</p>
        
        <form method="POST" enctype="multipart/form-data" class="space-y-4">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Nama Alat</label>
                <input type="text" name="nama_alat" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-red-500 outline-none" value="<?php echo $data['nama_alat']; ?>" required>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Stok</label>
                <input type="number" name="stok" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-red-500 outline-none" value="<?php echo $data['stok']; ?>" required>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Status</label>
                <select name="status" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-red-500 outline-none">
                    <option value="Aman" <?php if($data['status'] == 'Aman') echo 'selected'; ?>>Aman</option>
                    <option value="Rusak" <?php if($data['status'] == 'Rusak') echo 'selected'; ?>>Rusak</option>
                </select>
            </div>

            <div class="bg-gray-50 p-4 rounded-xl border border-gray-200">
                <label class="block text-xs font-bold text-gray-500 mb-2 uppercase">Foto Saat Ini</label>
                <img src="img/<?php echo $data['gambar']; ?>" class="w-20 h-20 object-cover rounded-lg mb-3 shadow-sm border border-white">
                
                <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Ganti Foto (Kosongkan jika tidak diganti)</label>
                <input type="file" name="gambar" class="text-xs text-gray-500">
            </div>

            <div class="flex gap-3 pt-4">
                <button type="submit" name="update" class="flex-1 bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-xl shadow-lg transition">Simpan Perubahan</button>
                <a href="alat.php" class="px-6 py-3 bg-gray-200 text-gray-600 font-bold rounded-xl hover:bg-gray-300 transition">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>