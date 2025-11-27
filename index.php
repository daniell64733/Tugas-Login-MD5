<?php
include 'config.php';

// Cek apakah user sudah login
$is_logged_in = isset($_SESSION['user_id']);
if ($is_logged_in) {
    $username = $_SESSION['username'];
    $full_name = $_SESSION['full_name'];
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Login dengan Hashing MD5</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .navbar {
            background-color: rgba(52, 58, 64, 0.95);
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
        }

        .navbar-nav {
            display: flex;
            list-style: none;
        }

        .nav-item {
            margin-left: 1.5rem;
        }

        .nav-link {
            color: white;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            transition: background-color 0.3s;
        }

        .nav-link:hover {
            background-color: #495057;
        }

        .nav-link.login-btn {
            background-color: #28a745;
        }

        .nav-link.login-btn:hover {
            background-color: #218838;
        }

        .nav-link.logout-btn {
            background-color: #dc3545;
        }

        .nav-link.logout-btn:hover {
            background-color: #c82333;
        }

        .nav-link.dashboard-btn {
            background-color: #007bff;
        }

        .nav-link.dashboard-btn:hover {
            background-color: #0056b3;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .hero {
            text-align: center;
            padding: 4rem 1rem;
            color: white;
        }

        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .hero p {
            font-size: 1.3rem;
            max-width: 700px;
            margin: 0 auto 2rem;
            opacity: 0.9;
        }

        .btn {
            display: inline-block;
            padding: 0.8rem 1.5rem;
            background-color: #ff6b6b;
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
            background-color: #ff5252;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 4rem;
        }

        .feature-card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
        }

        .feature-card h3 {
            color: #495057;
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }

        .feature-card p {
            color: #6c757d;
        }

        .feature-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: #667eea;
        }

        .user-info {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin: 2rem auto;
            text-align: center;
        }

        .user-info h2 {
            color: #495057;
            margin-bottom: 1rem;
        }

        .footer {
            text-align: center;
            padding: 2rem;
            margin-top: 4rem;
            color: white;
            opacity: 0.8;
        }

        .demo-info {
            background: rgba(255, 255, 255, 0.1);
            padding: 1rem;
            border-radius: 8px;
            margin-top: 2rem;
            display: inline-block;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-brand">Sistem Login MD5</div>
        <ul class="navbar-nav">
            <?php if ($is_logged_in): ?>
                <li class="nav-item">
                    <span class="nav-link">Halo, <?php echo htmlspecialchars($username); ?>!</span>
                </li>
                <li class="nav-item">
                    <a href="dashboard.php" class="nav-link dashboard-btn">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a href="logout.php" class="nav-link logout-btn">Logout</a>
                </li>
            <?php else: ?>
                <li class="nav-item">
                    <a href="login.php" class="nav-link login-btn">Login</a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>

    <!-- Hero Section -->
    <div class="hero">
        <div class="container">
            <h1>Sistem Login dengan Hashing MD5</h1>
            <p>Solusi lengkap untuk sistem autentikasi pengguna dengan enkripsi password menggunakan algoritma MD5 untuk keamanan data.</p>

            <?php if ($is_logged_in): ?>
                <div class="user-info">
                    <h2>Selamat Datang Kembali!</h2>
                    <p>Anda sudah login sebagai <strong><?php echo htmlspecialchars($username); ?></strong></p>
                    <p>Nama: <?php echo htmlspecialchars($full_name); ?></p>
                    <a href="dashboard.php" class="btn" style="margin-top: 1rem;">Pergi ke Dashboard</a>
                </div>
            <?php else: ?>
                <a href="login.php" class="btn">Login Sekarang</a>

                <div class="demo-info">
                    <p><strong>Demo Login:</strong> username: <code>admin</code> | password: <code>123456</code></p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Features Section -->
    <div class="container">
        <div class="features">
            <div class="feature-card">
                <div class="feature-icon">🔒</div>
                <h3>Keamanan Password dengan MD5</h3>
                <p>Password pengguna dienkripsi menggunakan algoritma hashing MD5 untuk melindungi data sensitif dari akses tidak sah.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">👥</div>
                <h3>Manajemen Pengguna</h3>
                <p>Sistem lengkap untuk mengelola data pengguna termasuk registrasi, login, dan autentikasi sesi.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🚀</div>
                <h3>Antarmuka Responsif</h3>
                <p>Desain modern dan responsif yang dapat diakses dengan baik dari berbagai perangkat dan ukuran layar.</p>
            </div>
        </div>

        <div class="features">
            <div class="feature-card">
                <div class="feature-icon">📊</div>
                <h3>Dashboard Pengguna</h3>
                <p>Halaman dashboard pribadi untuk setiap pengguna setelah berhasil login ke sistem.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🔑</div>
                <h3>Sistem Session</h3>
                <p>Manajemen sesi pengguna yang aman dengan mekanisme logout yang membersihkan semua data sesi.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">⚙️</div>
                <h3>Mudah Dikustomisasi</h3>
                <p>Kode yang terstruktur dengan baik memudahkan pengembangan dan penambahan fitur sesuai kebutuhan.</p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Sistem Login MD5. Dibuat dengan PHP, MySQL, dan MD5 Hashing.</p>
            <p style="margin-top: 0.5rem; font-size: 0.9rem;">
                <strong>Catatan:</strong> MD5 sudah dianggap kurang aman untuk keamanan password.
                Dalam lingkungan produksi, disarankan menggunakan algoritma yang lebih kuat seperti bcrypt.
            </p>
        </div>
    </div>
</body>

</html>