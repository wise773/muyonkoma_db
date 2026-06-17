<?php
session_start();

require_once 'config.php';

// Basic admin check: ensure user logged in and has admin flag
if (!isset($_SESSION['user_id']) || empty($_SESSION['is_admin'])) {
    header('Location: index.php');
    exit();
}

// Detect whether `is_admin` column exists
$hasIsAdmin = false;
$colCheck = $conn->query("SHOW COLUMNS FROM users LIKE 'is_admin'");
if ($colCheck && $colCheck->num_rows > 0) {
    $hasIsAdmin = true;
}

$message = '';
$message_type = '';

// Handle status updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'update_status' && isset($_POST['report_id']) && isset($_POST['new_status'])) {
        $report_id = (int) $_POST['report_id'];
        $new_status = trim($_POST['new_status']);
        $allowed = ['pending','in_progress','resolved','closed'];
        if (!in_array($new_status, $allowed)) {
            $message = 'Invalid status.';
            $message_type = 'error';
        } else {
            $up = $conn->prepare("UPDATE reports SET status = ? WHERE id = ?");
            if ($up) {
                $up->bind_param('si', $new_status, $report_id);
                if ($up->execute()) {
                    $message = 'Report status updated.';
                    $message_type = 'success';

                    // Audit
                    $ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
                    $log_stmt = $conn->prepare("INSERT INTO audit_log (user_id, action, ip_address, details) VALUES (?, ?, ?, ?)");
                    if ($log_stmt) {
                        $action = 'Admin Update Status';
                        $details = 'Report ID: ' . $report_id . ', New status: ' . $new_status;
                        $log_stmt->bind_param('isss', $_SESSION['user_id'], $action, $ip, $details);
                        $log_stmt->execute();
                        $log_stmt->close();
                    }
                } else {
                    $message = 'Failed to update status.';
                    $message_type = 'error';
                }
                $up->close();
            } else {
                $message = 'Database error.';
                $message_type = 'error';
            }
        }
    }
}

// Fetch summary stats
$stats = [];
$sstmt = $conn->prepare("SELECT status, COUNT(*) AS cnt FROM reports GROUP BY status");
if ($sstmt) {
    $sstmt->execute();
    $res = $sstmt->get_result();
    while ($r = $res->fetch_assoc()) {
        $stats[$r['status']] = $r['cnt'];
    }
    $sstmt->close();
}

// Fetch recent reports
$reports = [];
$rstmt = $conn->prepare("SELECT r.id, r.case_type, r.description, r.location, r.status, r.created_at, u.full_name, u.email FROM reports r LEFT JOIN users u ON r.user_id = u.id ORDER BY r.created_at DESC LIMIT 50");
if ($rstmt) {
    $rstmt->execute();
    $res = $rstmt->get_result();
    $reports = $res->fetch_all(MYSQLI_ASSOC);
    $rstmt->close();
}

// Fetch user list (basic)
$users = [];
if ($hasIsAdmin) {
    $ustmt = $conn->prepare("SELECT id, full_name, email, is_admin, created_at FROM users ORDER BY created_at DESC LIMIT 100");
} else {
    $ustmt = $conn->prepare("SELECT id, full_name, email, created_at FROM users ORDER BY created_at DESC LIMIT 100");
}
if ($ustmt) {
    $ustmt->execute();
    $res = $ustmt->get_result();
    $users = $res->fetch_all(MYSQLI_ASSOC);
    $ustmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Admin Panel | Muyonkoma</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body{font-family:Inter, system-ui, -apple-system, sans-serif;background:radial-gradient(circle at top left, rgba(43, 106, 203, 0.12), transparent 24%), radial-gradient(circle at bottom right, rgba(244, 211, 94, 0.08), transparent 28%), #f4f8ff;color:#172b4d;margin:0}
        header{background:linear-gradient(135deg,#2b6acb 0%,#1f5bb3 100%);display:flex;justify-content:space-between;align-items:center;padding:18px 26px;color:#fff}
        header .brand{font-weight:700}
        header .controls{display:flex;gap:12px;align-items:center}
        .container{max-width:1200px;margin:24px auto;padding:0 18px}
        .grid{display:grid;grid-template-columns:1fr 380px;gap:18px}
        .card{background:#fff;padding:22px;border-radius:18px;box-shadow:0 20px 40px rgba(43,106,203,0.08);border:1px solid rgba(43,106,203,0.1)}
        .cards-row{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:18px}
        .stat{padding:16px;border-radius:18px;background:linear-gradient(135deg,#2b6acb 0%,#1f5bb3 100%);color:#fff;box-shadow:0 12px 24px rgba(43,106,203,0.14)}
        table{width:100%;border-collapse:collapse;font-size:0.95rem}
        th,td{padding:12px;border-bottom:1px solid #eef3fb;text-align:left}
        th{background:#f6f9ff;font-weight:700;color:#2b6acb}
        .small{font-size:0.85rem;color:#5b6d8b}
        .description-cell{max-width:360px;white-space:pre-wrap;word-break:break-word;line-height:1.4;font-size:0.92rem;color:#253858}
        .status-pill{display:inline-block;padding:6px 10px;border-radius:999px;font-weight:600}
        .st-pending{background:#e5f0ff;color:#1f5bb3}
        .st-in_progress{background:#dbe8ff;color:#1a4397}
        .st-resolved{background:#d4edda;color:#155724}
        .st-closed{background:#e2e3e5;color:#383d41}
        .action-form{display:flex;gap:8px;align-items:center}
        .btn{padding:10px 14px;border-radius:12px;border:none;cursor:pointer;font-weight:600;transition:transform .25s ease,box-shadow .25s ease}
        .btn-primary{background:#2b6acb;color:#fff;box-shadow:0 10px 22px rgba(43,106,203,0.18)}
        .btn-primary:hover{transform:translateY(-1px);box-shadow:0 14px 30px rgba(43,106,203,0.2)}
        header .controls a{color:#fff;}
        .btn-ghost{background:transparent;border:1px solid rgba(255,255,255,0.35);color:#fff}
        .btn-ghost:hover{background:rgba(255,255,255,0.18)}
    </style>
</head>
<body>
    <header>
        <div class="brand"><i class="fas fa-shield-alt"></i> Muyonkoma Admin</div>
        <div class="controls">
            <div class="small">Signed in as <?php echo htmlspecialchars($_SESSION['user_name']); ?></div>
            <a class="btn btn-ghost" href="dashboard.php">User View</a>
            <a class="btn btn-ghost" href="logout.php">Logout</a>
        </div>
    </header>

    <div class="container">
        <?php if (!empty($message)): ?>
            <div class="card" style="margin-bottom:12px;">
                <div class="small" style="color:<?php echo $message_type==='success'?'#155724':'#721c24'; ?>"><?php echo htmlspecialchars($message); ?></div>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="cards-row">
                <div class="stat">
                    <div class="small">Pending</div>
                    <div style="font-size:1.4rem;font-weight:700"><?php echo $stats['pending'] ?? 0; ?></div>
                </div>
                <div class="stat">
                    <div class="small">In Progress</div>
                    <div style="font-size:1.4rem;font-weight:700"><?php echo $stats['in_progress'] ?? 0; ?></div>
                </div>
                <div class="stat">
                    <div class="small">Resolved</div>
                    <div style="font-size:1.4rem;font-weight:700"><?php echo $stats['resolved'] ?? 0; ?></div>
                </div>
            </div>

            <h3 style="margin:8px 0 12px;">Recent Reports</h3>
            <div style="overflow:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>User</th>
                            <th>Type</th>
                            <th>Description</th>
                            <th>Location</th>
                            <th>Submitted</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reports as $rep): ?>
                            <tr>
                                <td><?php echo $rep['id']; ?></td>
                                <td><div style="font-weight:700"><?php echo htmlspecialchars($rep['full_name'] ?: '—'); ?></div><div class="small"><?php echo htmlspecialchars($rep['email'] ?: ''); ?></div></td>
                                <td><?php echo htmlspecialchars($rep['case_type']); ?></td>
                                <td class="description-cell"><?php echo nl2br(htmlspecialchars($rep['description'])); ?></td>
                                <td><?php echo htmlspecialchars($rep['location']); ?></td>
                                <td class="small"><?php echo date('M d, Y', strtotime($rep['created_at'])); ?></td>
                                <td><span class="status-pill st-<?php echo $rep['status']; ?>"><?php echo ucfirst($rep['status']); ?></span></td>
                                <td>
                                    <form class="action-form" method="POST" action="admin.php">
                                        <input type="hidden" name="report_id" value="<?php echo $rep['id']; ?>">
                                        <select name="new_status">
                                            <option value="pending">Pending</option>
                                            <option value="in_progress">In Progress</option>
                                            <option value="resolved">Resolved</option>
                                            <option value="closed">Closed</option>
                                        </select>
                                        <input type="hidden" name="action" value="update_status">
                                        <button class="btn btn-primary" type="submit">Update</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div style="height:18px"></div>

        <div class="grid">
            <div class="card">
                <h3>Users</h3>
                <div style="overflow:auto;">
                    <table>
                        <thead>
                            <tr><th>#</th><th>Name</th><th>Email</th><th>Role</th><th>Joined</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $u): ?>
                                <tr>
                                    <td><?php echo $u['id']; ?></td>
                                    <td><?php echo htmlspecialchars($u['full_name']); ?></td>
                                    <td class="small"><?php echo htmlspecialchars($u['email']); ?></td>
                                    <td><?php echo $u['is_admin'] ? 'Admin' : 'User'; ?></td>
                                    <td class="small"><?php echo date('M d, Y', strtotime($u['created_at'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <h3>Quick Actions</h3>
                <p class="small">Use these tools to manage reports and users.</p>
                <div style="margin-top:12px;display:flex;flex-direction:column;gap:8px">
                    <a href="admin.php" class="btn btn-ghost">Refresh Data</a>
                    <a href="logout.php" class="btn btn-ghost">Sign out</a>
                </div>
            </div>
        </div>

    </div>
</body>
</html>
