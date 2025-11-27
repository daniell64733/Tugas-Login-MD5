<?php
include 'config.php';

// Cek apakah user sudah login dan memiliki akses
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = md5($_POST['password']); // Hash MD5
    $email = $_POST['email'];
    $full_name = $_POST['full_name'];

    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, password, email, full_name) VALUES (?, ?, ?, ?)");
        $stmt->execute([$username, $password, $email, $full_name]);

        $success = "User berhasil ditambahkan!";
    } catch (PDOException $e) {
        $error = "Gagal menambahkan user: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah User</title>
    <link rel="stylesheet" href="style.css"> <!-- Gunakan style yang sama -->
</head>

<body>
    <!-- Navbar (sama seperti dashboard) -->
    <nav class="navbar">
        <div class="navbar-brand">Sistem Saya</div>
        <ul class="navbar-nav">
            <li class="nav-item"><a href="dashboard.php" class="nav-link">Dashboard</a></li>
            <li class="nav-item"><a href="add_user.php" class="nav-link">Tambah User</a></li>
            <li class="nav-item"><a href="logout.php" class="nav-link logout-btn">Logout</a></li>
        </ul>
    </nav>

    <div class="container">
        <div class="welcome-card">
            <h2>Tambah User Baru</h2>

            <?php if (isset($success)): ?>
                <div style="color: green; margin-bottom: 1rem;"><?php echo $success; ?></div>
            <?php endif; ?>

            <?php if (isset($error)): ?>
                <div style="color: red; margin-bottom: 1rem;"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label>Username:</label>
                    <input type="text" name="username" required>
                </div>

                <div class="form-group">
                    <label>Password:</label>
                    <input type="password" name="password" required>
                </div>

                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email">
                </div>

                <div class="form-group">
                    <label>Nama Lengkap:</label>
                    <input type="text" name="full_name">
                </div>

                <button type="submit">Tambah User</button>
            </form>
        </div>
    </div>
</body>

</html>