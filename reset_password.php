<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h3>Reset Password Users</h3>";

// Koneksi database
$host = "localhost";
$username = "root";
$password = "";
$database = "bookbase";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<p>✅ Database connected</p>";

// Password baru: 123456 (hash bcrypt)
$newPassword = password_hash('123456', PASSWORD_BCRYPT);

echo "<p>New hash: " . $newPassword . "</p>";

// Update semua user
$users = ['pembeli1', 'admin1', 'owner1'];

foreach ($users as $user) {
    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
    $stmt->bind_param("ss", $newPassword, $user);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo "<p style='color:green;'>✅ Password untuk <strong>$user</strong> berhasil direset!</p>";
        } else {
            echo "<p style='color:orange;'>⚠️ User <strong>$user</strong> tidak ditemukan di database.</p>";
        }
    } else {
        echo "<p style='color:red;'>❌ Gagal update $user: " . $stmt->error . "</p>";
    }
    $stmt->close();
}

// Verifikasi
echo "<hr><h4>Verifikasi:</h4>";
$result = $conn->query("SELECT id, username, role FROM users");

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='8' style='border-collapse:collapse;'>";
    echo "<tr><th>ID</th><th>Username</th><th>Role</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>{$row['username']}</td>";
        echo "<td>{$row['role']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Test password verify
    echo "<hr><h4>Test Login:</h4>";
    $stmt = $conn->prepare("SELECT username, password FROM users WHERE username = 'pembeli1'");
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    
    if ($user && password_verify('123456', $user['password'])) {
        echo "<p style='color:green;font-size:18px;'>✅ Password '123456' untuk pembeli1 VALID! Login seharusnya berhasil.</p>";
    } else {
        echo "<p style='color:red;'>❌ Password verify gagal</p>";
    }
    $stmt->close();
} else {
    echo "<p style='color:red;'>❌ Tidak ada user di database. Jalankan SQL INSERT dulu.</p>";
}

$conn->close();

echo "<hr>";
echo "<p>➡️ <a href='auth/login.php'>Klik di sini untuk Login</a></p>";
echo "<p>Username: <strong>pembeli1</strong> | Password: <strong>123456</strong></p>";
?>