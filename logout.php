<?php
session_start();
session_unset();
session_destroy();
echo "<script>
        alert('telah berhasil keluar dari sistem.');
        window.location='index.php'; 
      </script>";
?>