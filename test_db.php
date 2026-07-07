<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h3>Testing MySQLi Connection</h3>";

$host = "localhost";
$username = "root";
$password = "";
$database = "bookbase";

// Test 1: Koneksi
$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    echo "<p style='color:red;'>❌ Connection failed: " . $conn->connect_error . "</p>";
} else {
    echo "<p style='color:green;'>✅ Database connected successfully!</p>";
}

// Test 2: Query users
$result = $conn->query("SELECT * FROM users");
if ($result) {
    echo "<p>✅ Users table exists. Found: " . $result->num_rows . " user(s)</p>";
    while ($row = $result->fetch_assoc()) {
        echo "<p>- Username: {$row['username']}, Role: {$row['role']}</p>";
    }
} else {
    echo "<p style='color:red;'>❌ Users table error: " . $conn->error . "</p>";
}

// Test 3: Password verify
$stmt = $conn->prepare("SELECT password FROM users WHERE username = 'pembeli1'");
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user) {
    $testPassword = '123456';
    if (password_verify($testPassword, $user['password'])) {
        echo "<p style='color:green;'>✅ Password '123456' valid!</p>";
    } else {
        echo "<p style='color:red;'>❌ Password verify failed. Hash: " . substr($user['password'], 0, 30) . "...</p>";
        echo "<p>Need to re-hash password.</p>";
    }
}

$conn->close();
echo "<hr><p>Debug complete. Check errors above.</p>";
?>