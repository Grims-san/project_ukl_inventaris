<?php 
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    $login = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    $cek = mysqli_num_rows($login);

   if($cek > 0){
        $data = mysqli_fetch_assoc($login);

        // Simpan data ke session (Tambahkan id_user)
        $_SESSION['id_user']  = $data['id_user'];
        $_SESSION['username'] = $username;
        $_SESSION['role']     = $data['role'];

        if($data['role'] == "admin"){
            header("location:dashboard.php");
        } else if($data['role'] == "siswa"){
            header("location:user.php");
        }
    } else {
        header("location:login.php?pesan=gagal");
    }
}
?>