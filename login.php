<?php
session_start();
require_once 'config.php';

// Only accept POST for login
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit();
}

$email = isset($_POST['loginEmail']) ? trim($_POST['loginEmail']) : '';
$password = isset($_POST['loginPassword']) ? $_POST['loginPassword'] : '';

if (empty($email) || empty($password)) {
    $_SESSION['error'] = 'Please provide both email and password.';
    header('Location: index.php');
    exit();
}

// Detect whether `is_admin` column exists to avoid SQL errors on older schemas
$hasIsAdmin = false;
$colCheck = $conn->query("SHOW COLUMNS FROM users LIKE 'is_admin'");
if ($colCheck && $colCheck->num_rows > 0) {
    $hasIsAdmin = true;
}

// Build query depending on presence of column
if ($hasIsAdmin) {
    $sql = "SELECT id, full_name, password, is_admin FROM users WHERE email = ? LIMIT 1";
} else {
    $sql = "SELECT id, full_name, password FROM users WHERE email = ? LIMIT 1";
}

$stmt = $conn->prepare($sql);
if (!$stmt) {
    $_SESSION['error'] = 'Database error. Please try again.';
    header('Location: index.php');
    exit();
}

$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows === 1) {
    $user = $result->fetch_assoc();
    if (password_verify($password, $user['password'])) {
        // Successful login
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['is_admin'] = $hasIsAdmin ? (int) ($user['is_admin'] ?? 0) : 0;

        // Log the login
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
        $log_stmt = $conn->prepare("INSERT INTO audit_log (user_id, action, ip_address, details) VALUES (?, ?, ?, ?)");
        if ($log_stmt) {
            $action = 'User Login';
            $details = 'User logged in';
            $log_stmt->bind_param('isss', $user['id'], $action, $ip, $details);
            $log_stmt->execute();
            $log_stmt->close();
        }

        if (!empty($_SESSION['is_admin'])) {
            header('Location: admin.php');
            exit();
        }

        header('Location: dashboard.php');
        exit();
    }
}

// Invalid credentials
$_SESSION['error'] = 'Invalid email or password.';
$stmt->close();
header('Location: index.php');
exit();
?>