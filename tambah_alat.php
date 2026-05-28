<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){
    $nama   = $_POST['nama_alat'];
    $stok   = $_POST['stok'];
    $status = $_POST['status'];

    // LOGIKA UPLOAD GAMBAR
    $nama_file = $_FILES['gambar']['name'];
    $tmp_name = $_FILES['gambar']['tmp_name'];
    $error = $_FILES['gambar']['error'];

    if($error === 4) {
        $gambar = "default.jpg"; 
    } else {
        $ekstensiGambarValid = ['jpg', 'jpeg', 'png'];
        $ekstensiGambar = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));

        if(!in_array($ekstensiGambar, $ekstensiGambarValid)) {
            echo "<script>alert('Format gambar salah!'); window.location='tambah_alat.php';</script>";
            exit;
        }

        $namaFileBaru = uniqid() . '.' . $ekstensiGambar;
        move_uploaded_file($tmp_name, 'img/' . $namaFileBaru);
        $gambar = $namaFileBaru;
    }

    // Eksekusi Query
    $query = mysqli_query($koneksi, "INSERT INTO alat (nama_alat, stok, status, gambar) 
                                     VALUES ('$nama', '$stok', '$status', '$gambar')");
    
    if($query){
        echo "<script>alert('Alat berhasil ditambahkan!'); window.location='alat.php';</script>";
    } else {
        echo "Gagal: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Alat - TOLNESIA</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen p-6">
    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md border-t-8 border-red-600">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center uppercase tracking-wide">Tambah Alat Baru</h2>
        
        <form action="" method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="text" name="nama_alat" placeholder="Nama Alat (contoh: Router Cisco)" required
                   class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-red-500 outline-none">
            
            <input type="number" name="stok" placeholder="Jumlah Stok" required
                   class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-red-500 outline-none">
            
            <select name="status" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-red-500 outline-none">
                <option value="">-- Pilih Kondisi Alat --</option>
                <option value="Aman">Aman (Bisa Dipinjam)</option>
                <option value="Rusak">Rusak (Perlu Perbaikan)</option>
            </select>

            <div class="bg-gray-50 p-3 rounded-lg border-2 border-dashed border-gray-200">
                <label class="block text-xs font-bold text-gray-500 mb-2 uppercase">Foto Alat</label>
                <input type="file" name="gambar" class="text-xs text-gray-500">
            </div>

            <button type="submit" name="simpan" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-lg shadow-md transition duration-300">
                SIMPAN ALAT
            </button>
            <a href="alat.php" class="block text-center text-sm text-gray-400 hover:text-red-600 transition">Batal dan Kembali</a>
        </form>
    </div>
</body>
</html>