<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

require_once 'config.php';

$message = '';
$message_type = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_case'])) {
    $case_type = isset($_POST['case_type']) ? trim($_POST['case_type']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $location = isset($_POST['location']) ? trim($_POST['location']) : '';
    
    // Validate inputs
    $errors = [];
    
    if (empty($case_type)) {
        $errors[] = 'Please select a case type.';
    }
    
    if (empty($description)) {
        $errors[] = 'Please provide a description.';
    } elseif (strlen($description) < 10) {
        $errors[] = 'Description must be at least 10 characters.';
    }
    
    if (empty($location)) {
        $errors[] = 'Please specify a location.';
    }
    
    if (empty($errors)) {
        // Insert the case
        $stmt = $conn->prepare("INSERT INTO reports (user_id, case_type, description, location, status) VALUES (?, ?, ?, ?, ?)");
        
        if ($stmt) {
            $status = 'pending';
            $stmt->bind_param("issss", $_SESSION['user_id'], $case_type, $description, $location, $status);
            
            if ($stmt->execute()) {
                $case_id = $stmt->insert_id;
                $message = 'Case #' . $case_id . ' reported successfully! Our team will review it soon.';
                $message_type = 'success';
                
                // Log the action
                $ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
                $log_stmt = $conn->prepare("INSERT INTO audit_log (user_id, action, ip_address, details) VALUES (?, ?, ?, ?)");
                $action = 'Case Report';
                $details = 'Case ID: ' . $case_id . ', Type: ' . $case_type;
                $log_stmt->bind_param("isss", $_SESSION['user_id'], $action, $ip, $details);
                $log_stmt->execute();
                $log_stmt->close();
            } else {
                $message = 'Failed to submit case. Please try again.';
                $message_type = 'error';
            }
            $stmt->close();
        } else {
            $message = 'Database error. Please try again.';
            $message_type = 'error';
        }
    } else {
        $message = $errors[0];
        $message_type = 'error';
    }
}

// Get user's recent cases
$cases_query = $conn->prepare("SELECT id, case_type, description, location, status, created_at FROM reports WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$cases_query->bind_param("i", $_SESSION['user_id']);
$cases_query->execute();
$cases_result = $cases_query->get_result();
$user_cases = $cases_result->fetch_all(MYSQLI_ASSOC);
$cases_query->close();

// Count cases by status
$count_query = $conn->prepare("SELECT status, COUNT(*) as count FROM reports WHERE user_id = ? GROUP BY status");
$count_query->bind_param("i", $_SESSION['user_id']);
$count_query->execute();
$count_result = $count_query->get_result();
$case_counts = [];
while ($row = $count_result->fetch_assoc()) {
    $case_counts[$row['status']] = $row['count'];
}
$count_query->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Muyonkoma</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: radial-gradient(circle at top left, rgba(43, 106, 203, 0.12), transparent 24%),
                        radial-gradient(circle at bottom right, rgba(244, 211, 94, 0.12), transparent 28%),
                        #f5f7fa;
            color: #172b4d;
        }

        header {
            background: linear-gradient(135deg, #2b6acb 0%, #1f4bab 100%);
            color: #fff;
            padding: 20px 0;
            box-shadow: 0 4px 18px rgba(36, 54, 126, 0.18);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.8em;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .user-menu a {
            color: #fff;
            text-decoration: none;
        }

        .logout-btn {
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
            border: 2px solid rgba(255, 255, 255, 0.5);
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
        }

        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            border-color: rgba(255, 255, 255, 0.8);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .page-grid {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 28px;
            align-items: start;
        }

        .sidebar {
            position: sticky;
            top: 100px;
            align-self: start;
        }

        .profile-card {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.96), rgba(255, 255, 255, 0.88));
            border: 1px solid rgba(43, 106, 203, 0.12);
            border-radius: 24px;
            padding: 28px;
            box-shadow: 0 18px 40px rgba(43, 106, 203, 0.08);
            backdrop-filter: blur(16px);
        }

        .profile-card .avatar {
            width: 84px;
            height: 84px;
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, rgba(43, 106, 203, 0.14), rgba(244, 211, 94, 0.18));
            color: var(--primary);
            font-size: 2rem;
            margin-bottom: 18px;
            box-shadow: inset 0 1px 3px rgba(255,255,255,0.65);
        }

        .profile-card h3 {
            font-size: 1.35rem;
            margin-bottom: 8px;
        }

        .profile-card p {
            color: var(--text-light);
            line-height: 1.75;
            margin-bottom: 20px;
        }

        .profile-meta {
            display: grid;
            gap: 10px;
            margin-bottom: 22px;
        }

        .profile-meta span {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 14px;
            border-radius: 16px;
            background: rgba(43, 106, 203, 0.06);
            color: var(--text-light);
            font-size: 0.95rem;
            font-weight: 500;
        }

        .profile-meta strong {
            color: var(--text);
        }

        .shortcut-grid {
            display: grid;
            gap: 12px;
        }

        .shortcut-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 16px;
            border-radius: 18px;
            background: #fff;
            border: 1px solid rgba(43, 106, 203, 0.12);
            box-shadow: inset 0 1px 3px rgba(43, 106, 203, 0.04);
            color: var(--text);
            text-decoration: none;
            transition: transform var(--transition), box-shadow var(--transition), border-color var(--transition);
        }

        .shortcut-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 35px rgba(43, 106, 203, 0.12);
            border-color: rgba(43, 106, 203, 0.18);
        }

        .shortcut-btn span {
            font-size: 1.05rem;
            color: var(--secondary);
        }

        .main-panel {
            display: flex;
            flex-direction: column;
            gap: 26px;
        }

        .welcome-section {
            background: rgba(255, 255, 255, 0.95);
            padding: 32px;
            border-radius: 24px;
            box-shadow: 0 22px 44px rgba(36, 54, 126, 0.08);
            margin-bottom: 0;
            border: 1px solid rgba(43, 106, 203, 0.1);
        }

        .welcome-section h2 {
            color: #2b6acb;
            margin-bottom: 10px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }

        .stat-card {
            background: linear-gradient(135deg, #2b6acb 0%, #1f5bb3 100%);
            color: #fff;
            padding: 24px;
            border-radius: 18px;
            text-align: center;
            box-shadow: 0 16px 32px rgba(43, 106, 203, 0.18);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(43, 106, 203, 0.24);
        }

        .stat-number {
            font-size: 2.5em;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 0.9em;
            opacity: 0.9;
        }

        .alert {
            padding: 16px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            animation: slideIn 0.3s ease-out;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: rgba(43, 106, 203, 0.08);
            color: #163f7d;
            border-left: 4px solid #2b6acb;
        }

        .alert-error {
            background: rgba(220, 71, 97, 0.12);
            color: #84242a;
            border-left: 4px solid #d1465b;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 20px;
        }

        .card {
            background: #fff;
            padding: 28px;
            border-radius: 22px;
            box-shadow: 0 20px 36px rgba(43, 106, 203, 0.12);
            border: 1px solid rgba(43, 106, 203, 0.12);
            transition: transform 0.25s ease, border-color 0.25s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            border-color: rgba(43, 106, 203, 0.18);
        }

        .card h3 {
            color: #2b6acb;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }

        select,
        input[type="text"],
        textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-family: inherit;
            font-size: 0.95em;
            transition: border 0.3s;
        }

        select:focus,
        input[type="text"]:focus,
        textarea:focus {
            outline: none;
            border-color: #2b6acb;
            box-shadow: 0 0 0 4px rgba(43, 106, 203, 0.12);
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        .btn {
            width: 100%;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #ff7a37 0%, #f4d35e 100%);
            color: #172b4d;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(255, 122, 55, 0.3);
        }

        .recent-cases {
            margin-top: 20px;
        }

        .case-item {
            background: #f9f9f9;
            padding: 18px;
            border-radius: 18px;
            margin-bottom: 14px;
            border-left: 4px solid #2b6acb;
            transition: all 0.3s;
        }

        .case-item:hover {
            background: #f0f0f0;
            transform: translateX(5px);
        }

        .case-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }

        .case-type {
            font-weight: 600;
            color: #667eea;
        }

        .case-status {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8em;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-in_progress {
            background: #cce5ff;
            color: #004085;
        }

        .status-resolved {
            background: #d4edda;
            color: #155724;
        }

        .status-closed {
            background: #e2e3e5;
            color: #383d41;
        }

        .case-meta {
            font-size: 0.85em;
            color: #666;
            margin-top: 8px;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #999;
        }

        .empty-state i {
            font-size: 3em;
            margin-bottom: 10px;
            opacity: 0.5;
        }

        @media (max-width: 768px) {
            .content-grid {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .header-content {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .user-menu {
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <div class="logo">
                <i class="fas fa-heart"></i> Muyonkoma
            </div>
            <div class="user-menu">
                <div class="user-info">
                    <div class="user-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <span><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                </div>
                <a href="logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="welcome-section">
            <h2><i class="fas fa-hand-wave"></i> Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h2>
            <p>Help make a difference by reporting cases and connecting with resources.</p>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $case_counts['pending'] ?? 0; ?></div>
                    <div class="stat-label">Pending Cases</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $case_counts['in_progress'] ?? 0; ?></div>
                    <div class="stat-label">In Progress</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $case_counts['resolved'] ?? 0; ?></div>
                    <div class="stat-label">Resolved</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo array_sum($case_counts); ?></div>
                    <div class="stat-label">Total Reports</div>
                </div>
            </div>
        </div>

        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $message_type; ?>">
                <i class="fas fa-<?php echo $message_type == 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <div class="content-grid">
            <div class="card">
                <h3><i class="fas fa-file-alt"></i> Report a New Case</h3>
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="case_type"><i class="fas fa-list"></i> Type of Case</label>
                        <select id="case_type" name="case_type" required>
                            <option value="">-- Select a case type --</option>
                            <option value="Child Abuse">🚨 Child Abuse</option>
                            <option value="School Issue">🏫 School Issue</option>
                            <option value="Health Concern">⚕️ Health Concern</option>
                            <option value="Safety Threat">⚠️ Safety Threat</option>
                            <option value="Other">📋 Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="description"><i class="fas fa-pen"></i> Description</label>
                        <textarea id="description" name="description" placeholder="Describe what happened, when, where, and any other important details..." required></textarea>
                    </div>

                    <div class="form-group">
                        <label for="location"><i class="fas fa-map-marker-alt"></i> Location</label>
                        <input type="text" id="location" name="location" placeholder="e.g., Lusaka, Copperbelt, Zambia" required>
                    </div>

                    <button type="submit" name="submit_case" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Submit Case Report
                    </button>
                </form>
            </div>

            <div class="card">
                <h3><i class="fas fa-history"></i> Recent Cases</h3>
                <div class="recent-cases">
                    <?php if (empty($user_cases)): ?>
                        <div class="empty-state">
                            <i class="fas fa-inbox"></i>
                            <p>No cases reported yet.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($user_cases as $case): ?>
                            <div class="case-item">
                                <div class="case-header">
                                    <div class="case-type">#<?php echo $case['id']; ?> - <?php echo htmlspecialchars($case['case_type']); ?></div>
                                    <div class="case-status status-<?php echo $case['status']; ?>">
                                        <?php echo ucfirst($case['status']); ?>
                                    </div>
                                </div>
                                <p style="font-size: 0.9em; color: #555; margin-bottom: 5px;">
                                    <?php echo htmlspecialchars(substr($case['description'], 0, 100)) . (strlen($case['description']) > 100 ? '...' : ''); ?>
                                </p>
                                <div class="case-meta">
                                    <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($case['location']); ?> |
                                    <i class="fas fa-calendar"></i> <?php echo date('M d, Y', strtotime($case['created_at'])); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>