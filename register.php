<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign Up - sistem inventaris alat lab</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .register-container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 350px; text-align: center; }
        .header-red { background: #FF0000; color: white; padding: 10px; border-radius: 10px 10px 0 0; margin: -30px -30px 20px -30px; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #FF0000; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; margin-top: 10px; }
        .login-link { margin-top: 15px; font-size: 13px; }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="header-red">
            <h3>Buat Akun Baru</h3>
        </div>
        <form action="proses_register.php" method="POST">
            <input type="text" name="username" placeholder="Username Baru" required>
            <input type="password" name="password" placeholder="Password Baru" required>
            <input type="hidden" name="role" value="siswa">
            <button type="submit" name="register">Sign Up</button>
        </form>
        <div class="login-link">
            Sudah punya akun? <a href="login.php">Login di sini</a>
        </div>
    </div>
</body>
</html>
