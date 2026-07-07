<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli("localhost", "root", "", "bookbase");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<h3>Daftar User di Database:</h3>";
echo "<table border='1' cellpadding='10' style='border-collapse:collapse;'>";
echo "<tr><th>ID</th><th>Username</th><th>Role</th><th>Password Hash</th></tr>";

$result = $conn->query("SELECT id, username, role, password FROM users");
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>{$row['id']}</td>";
    echo "<td>{$row['username']}</td>";
    echo "<td><strong>{$row['role']}</strong></td>";
    echo "<td><small>" . substr($row['password'], 0, 30) . "...</small></td>";
    echo "</tr>";
}
echo "</table>";

echo "<hr>";
echo "<h4>Test Redirect:</h4>";

// Test masing-masing user
$users = ['pembeli1', 'admin1', 'owner1'];
foreach ($users as $username) {
    $stmt = $conn->prepare("SELECT role FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    
    if ($user) {
        $redirectPage = match($user['role']) {
            'admin' => 'admin.php',
            'owner' => 'owner.php',
            default => 'index.php'
        };
        echo "<p>✅ <strong>$username</strong> → Role: <strong>{$user['role']}</strong> → Redirect ke: <strong>$redirectPage</strong></p>";
    } else {
        echo "<p>❌ <strong>$username</strong> tidak ditemukan!</p>";
    }
    $stmt->close();
}

$conn->close();
?>