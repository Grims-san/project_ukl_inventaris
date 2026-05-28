<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white shadow-2xl rounded-2xl overflow-hidden w-full max-w-sm">
        <div class="bg-red-600 p-6 text-center text-white">
            <h1 class="text-2xl font-bold uppercase tracking-widest">Inventaris Lab</h1>
            <p class="text-red-100 text-sm mt-1">Sistem Inventaris Lab </p>
        </div>

        <div class="p-8">
            <?php if(isset($_GET['pesan']) && $_GET['pesan'] == "gagal"): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded mb-4 text-sm text-center">
                    Username atau Password Salah!
                </div>
            <?php endif; ?>

            <form action="proses_login.php" method="POST" class="space-y-4">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Username</label>
                    <input type="text" name="username" placeholder="Masukkan username" required
                        class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 transition">
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                    <input type="password" name="password" placeholder="********" required
                        class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 transition">
                </div>
                
                <button type="submit" name="login" 
                    class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-lg shadow-lg transition duration-300 uppercase tracking-wider text-sm mt-4">
                    Continue
                </button>
            </form>

            <div class="mt-6 text-center text-gray-500 text-sm">
                Don't have an account? <a href="register.php" class="text-red-600 font-bold hover:underline">Sign up</a>
            </div>
        </div>
    </div>

</body>
</html>