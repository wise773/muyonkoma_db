<?php
// One-time admin creation script.
// Usage:
// 1) Visit in browser: create_admin.php
// 2) Fill form and submit to create or promote an admin account.
// After use, delete this file.

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $full_name = isset($_POST['full_name']) ? trim($_POST['full_name']) : 'Site Admin';

    if (empty($email) || empty($password)) {
        echo "<p style='color:red;'>Email and password are required.</p>";
        echo "<p><a href='create_admin.php'>Back</a></p>";
        exit;
    }

    // Ensure is_admin column exists
    $colCheck = $conn->query("SHOW COLUMNS FROM users LIKE 'is_admin'");
    if ($colCheck && $colCheck->num_rows === 0) {
        $alter = $conn->query("ALTER TABLE users ADD COLUMN is_admin TINYINT(1) NOT NULL DEFAULT 0");
        if (!$alter) {
            echo "<p style='color:red;'>Failed to add is_admin column: " . htmlspecialchars($conn->error) . "</p>";
            exit;
        }
    }

    // Check if user exists
    $check = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
    $check->bind_param('s', $email);
    $check->execute();
    $res = $check->get_result();

    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $uid = (int) $row['id'];

        // Update password and promote to admin
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $up = $conn->prepare("UPDATE users SET password = ?, is_admin = 1, full_name = ? WHERE id = ?");
        $up->bind_param('ssi', $hash, $full_name, $uid);
        if ($up->execute()) {
            echo "<p style='color:green;'>User promoted to admin and password updated for {$email}.</p>";
        } else {
            echo "<p style='color:red;'>Failed to update user: " . htmlspecialchars($conn->error) . "</p>";
        }
        $up->close();
    } else {
        // Insert new admin user
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $ins = $conn->prepare("INSERT INTO users (full_name, email, password, is_admin, created_at) VALUES (?, ?, ?, 1, NOW())");
        if (!$ins) {
            echo "<p style='color:red;'>Prepare failed: " . htmlspecialchars($conn->error) . "</p>";
            exit;
        }
        $ins->bind_param('sss', $full_name, $email, $hash);
        if ($ins->execute()) {
            echo "<p style='color:green;'>Admin user created: {$email}</p>";
        } else {
            echo "<p style='color:red;'>Failed to create user: " . htmlspecialchars($conn->error) . "</p>";
        }
        $ins->close();
    }

    // Simple audit log
    if (isset($uid) && $uid) $useId = $uid; else $useId = $conn->insert_id;
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    $log = $conn->prepare("INSERT INTO audit_log (user_id, action, ip_address, details) VALUES (?, ?, ?, ?)");
    if ($log) {
        $act = 'Create Admin';
        $details = 'Admin account created/promoted for ' . $email;
        $log->bind_param('isss', $useId, $act, $ip, $details);
        $log->execute();
        $log->close();
    }

    echo "<p>Please delete this file (create_admin.php) now for security.</p>";
    exit;
}

// Show simple form
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Create Admin</title></head>
<body>
    <h3>Create / Promote Admin</h3>
    <form method="post" action="create_admin.php">
        <label>Full name<br><input name="full_name" value="Site Admin"></label><br><br>
        <label>Email<br><input name="email" value="admin@muyonkoma.local"></label><br><br>
        <label>Password<br><input name="password" value="Admin12345!"></label><br><br>
        <button type="submit">Create Admin</button>
    </form>
    <p>After success, delete this file for security.</p>
</body>
</html>
