<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Inventaris Lab </title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        
        /* Navbar Styling */
        .navbar { background-color: white; border-bottom: 2px solid #f2f2f2; }
        .navbar-brand { font-weight: bold; color: #FF0000 !important; }
        
        /* Hero Section */
        .hero { 
            height: 90vh; 
            background: linear-gradient(rgba(255,255,255,0.8), rgba(255,255,255,0.8)), 
                        url('https://images.unsplash.com/photo-1517077304055-6e89abbf09b0?auto=format&fit=crop&q=80'); 
            background-size: cover;
            display: flex;
            align-items: center;
        }
        .hero h1 { font-size: 3.5rem; font-weight: 800; color: #333; }
        .hero span { color: #FF0000; }
        .btn-login { background-color: #FF0000; color: white; border-radius: 20px; padding: 8px 25px; font-weight: 600; }
        .btn-login:hover { background-color: #cc0000; color: white; }
    </style>
</head>
<body>

    <!-- Navbar dengan Tombol Login di Pojok Kanan -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">Sistem Inventaris Lab</a>
            <div class="ml-auto">
                <a href="login.php" class="btn btn-login shadow-sm">Login</a>
            </div>
        </div>
    </nav>

    <!-- Hero Content -->
    <section class="hero">
        <div class="container">
            <div class="row">
                <div class="col-md-7">
                    <h1>Kelola Alat Lab <span>Lebih Mudah</span> & Terorganisir.</h1>
                    <p class="lead text-secondary mt-3">
                        Sistem manajemen inventaris alat laboratorium khusus untuk 
                        <strong>SMK Telkom Sidoarjo</strong>. Pantau stok, kondisi, dan peminjaman dalam satu dashboard.
                    </p>
                    <div class="mt-4">
                        <a href="#about" class="btn btn-outline-danger btn-lg mr-2">Pelajari Lebih Lanjut</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Singkat -->
    <footer class="py-4 bg-light text-center">
        <p class="text-muted mb-0">&copy; 2026 Sistem Inventaris Lab - SMK Telkom Sidoarjo</p>
    </div>

</body>
</html>