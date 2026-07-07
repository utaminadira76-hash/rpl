<?php
// Tampilkan error untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

class Database {
    private $host = "localhost";
    private $db_name = "bookbase";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new mysqli($this->host, $this->username, $this->password, $this->db_name);
            
            if ($this->conn->connect_error) {
                throw new Exception("Connection failed: " . $this->conn->connect_error);
            }
            
            $this->conn->set_charset("utf8");
        } catch (Exception $e) {
            die("Connection error: " . $e->getMessage());
        }
        return $this->conn;
    }
}

// Helper functions - pakai function_exists agar tidak redeclare
if (!function_exists('isLoggedIn')) {
    function isLoggedIn() {
        return isset($_SESSION['user_id']) && isset($_SESSION['role']);
    }
}

if (!function_exists('isAdmin')) {
    function isAdmin() {
        return isLoggedIn() && $_SESSION['role'] === 'admin';
    }
}

if (!function_exists('isOwner')) {
    function isOwner() {
        return isLoggedIn() && $_SESSION['role'] === 'owner';
    }
}

if (!function_exists('isPembeli')) {
    function isPembeli() {
        return isLoggedIn() && $_SESSION['role'] === 'pembeli';
    }
}

if (!function_exists('redirectIfNotLoggedIn')) {
    function redirectIfNotLoggedIn() {
        if (!isLoggedIn()) {
            header("Location: auth/login.php");
            exit();
        }
    }
}

if (!function_exists('redirectIfNotRole')) {
    function redirectIfNotRole($role) {
        redirectIfNotLoggedIn();
        if ($_SESSION['role'] !== $role) {
            header("Location: auth/login.php?error=unauthorized");
            exit();
        }
    }
}
?>