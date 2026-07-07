<?php
session_start();
require_once '../config/database.php';

// === DEBUG: HAPUS SETELAH BERHASIL ===
// Uncomment baris di bawah untuk melihat isi session
// echo "<pre>SESSION: "; print_r($_SESSION); echo "</pre>";

// Jika sudah login, redirect sesuai role
if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
    $role = $_SESSION['role'];
    // DEBUG
    echo "DEBUG: Sudah login sebagai <strong>$role</strong>. Redirecting...";
    
    switch ($role) {
        case 'admin': 
            header("Location: ../admin.php"); 
            exit();
        case 'owner': 
            header("Location: ../owner.php"); 
            exit();
        case 'pembeli':
        default: 
            header("Location: ../index.php"); 
            exit();
    }
}

$error = '';
$debugInfo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Username dan password harus diisi!';
    } else {
        $database = new Database();
        $db = $database->getConnection();
        
        $stmt = $db->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            // DEBUG
            $debugInfo = "DEBUG: User ditemukan. Role di DB: <strong>{$user['role']}</strong><br>";
            
        if (password_verify($password, $user['password'])) {
    // HAPUS session lama dulu
            session_unset();     // Hapus semua variabel session
            session_destroy();   // Hancurkan session lama
            session_start();     // Mulai session baru
    
    // Set session baru
     $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['fullname'] = $user['fullname'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['email'] = $user['email'];
    
    // DEBUG
    $debugInfo .= "DEBUG: Session baru dibuat. Role: <strong>{$_SESSION['role']}</strong><br>";
                $debugInfo .= "DEBUG: Akan redirect ke halaman sesuai role...<br>";
                
                // Redirect sesuai role
                switch ($user['role']) {
                    case 'admin':
                        $debugInfo .= "DEBUG: Redirect ke <strong>admin.php</strong>";
                        header("Location: ../admin.php");
                        exit();
                    case 'owner':
                        $debugInfo .= "DEBUG: Redirect ke <strong>owner.php</strong>";
                        header("Location: ../owner.php");
                        exit();
                    default:
                        $debugInfo .= "DEBUG: Redirect ke <strong>index.php</strong> (default)";
                        header("Location: ../index.php");
                        exit();
                }
            } else {
                $error = 'Password salah!';
                $debugInfo = "DEBUG: Password verify GAGAL<br>";
            }
        } else {
            $error = 'Username tidak ditemukan!';
        }
        $stmt->close();
        $db->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - BookBase</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 450px;
        }
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .debug-box {
            background: #fff3cd;
            border: 1px solid #ffc107;
            border-radius: 8px;
            padding: 10px 15px;
            margin-bottom: 15px;
            font-family: monospace;
            font-size: 0.85rem;
        }
        .role-info {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 12px;
            margin-top: 15px;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-header">
            <h2 class="fw-bold">📚 BookBase</h2>
            <p class="text-muted">Login ke akun Anda</p>
        </div>
        
        <?php if ($debugInfo): ?>
            <div class="debug-box"><?= $debugInfo ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label fw-semibold">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2 mt-2 fw-semibold">
                <i class="bi bi-box-arrow-in-right me-2"></i>Login
            </button>
        </form>
        
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>