
<?php
session_start();
require_once 'config.php';

// If already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    // Redirect GET requests to index
    header('Location: index.php');
    exit();
}

// Get and sanitize input
// Accept either the explicit field names used here or the older names
$full_name = isset($_POST['signupName']) ? trim($_POST['signupName']) : (isset($_POST['full_name']) ? trim($_POST['full_name']) : '');
$email = isset($_POST['signupEmail']) ? trim($_POST['signupEmail']) : (isset($_POST['email']) ? trim($_POST['email']) : '');
$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$password = isset($_POST['signupPassword']) ? $_POST['signupPassword'] : (isset($_POST['password']) ? $_POST['password'] : '');
$password_confirm = isset($_POST['signupConfirm']) ? $_POST['signupConfirm'] : (isset($_POST['password_confirm']) ? $_POST['password_confirm'] : '');

// Validate inputs
$errors = [];

if (empty($full_name)) {
    $errors[] = 'Full name is required.';
}

if (strlen($full_name) < 3 || strlen($full_name) > 255) {
    $errors[] = 'Full name must be between 3 and 255 characters.';
}

if (empty($email)) {
    $errors[] = 'Email is required.';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}

if (empty($password)) {
    $errors[] = 'Password is required.';
}

if (strlen($password) < 6) {
    $errors[] = 'Password must be at least 6 characters.';
}

if ($password !== $password_confirm) {
    $errors[] = 'Passwords do not match.';
}

// If there are errors, redirect back
if (!empty($errors)) {
    $_SESSION['error'] = $errors[0]; // Show first error
    header('Location: index.php');
    exit();
}

// Check if email already exists
$check_stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
if (!$check_stmt) {
    $_SESSION['error'] = 'Database error. Please try again.';
    header('Location: index.php');
    exit();
}
$check_stmt->bind_param('s', $email);
$check_stmt->execute();
$check_stmt->store_result();

if ($check_stmt->num_rows > 0) {
    $_SESSION['error'] = 'This email is already registered. Please login or use a different email.';
    $check_stmt->close();
    header('Location: index.php');
    exit();
}
$check_stmt->close();

// Hash password
$hashed_password = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

// Insert new user
$insert_stmt = $conn->prepare("INSERT INTO users (full_name, email, password, phone) VALUES (?, ?, ?, ?)");
if (!$insert_stmt) {
    $_SESSION['error'] = 'Database error. Please try again.';
    header('Location: index.php');
    exit();
}

$insert_stmt->bind_param('ssss', $full_name, $email, $hashed_password, $phone);

if ($insert_stmt->execute()) {
    $user_id = $insert_stmt->insert_id;

    // Log the signup action
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    $log_stmt = $conn->prepare("INSERT INTO audit_log (user_id, action, ip_address, details) VALUES (?, ?, ?, ?)");
    if ($log_stmt) {
        $action = 'User Registration';
        $details = 'New user account created';
        $log_stmt->bind_param('isss', $user_id, $action, $ip, $details);
        $log_stmt->execute();
        $log_stmt->close();
    }

    $_SESSION['success'] = 'Account created successfully! Please login.';
    $insert_stmt->close();
    header('Location: index.php');
    exit();
} else {
    $_SESSION['error'] = 'Failed to create account. Please try again.';
    $insert_stmt->close();
    header('Location: index.php');
    exit();
}
?>