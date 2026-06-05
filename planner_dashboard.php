<?php require_once 'config.php';
requireLogin();
if(!hasRole('event_planner')) {
    header('Location: dashboard.php');
    exit();
}

// Get planner info
$stmt = $pdo->prepare("SELECT * FROM planners WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$planner = $stmt->fetch();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(isset($_POST['update_profile'])) {
        $mobile = $_POST['mobile'];
        $available = isset($_POST['available']) ? 1 : 0;
        $stmt = $pdo->prepare("UPDATE planners SET mobile = ?, is_available = ? WHERE user_id = ?");
        $stmt->execute([$mobile, $available, $_SESSION['user_id']]);
        $success = "Profile updated successfully!";
    }
    
    if(isset($_POST['accept_task'])) {
        $booking_id = $_POST['booking_id'];
        $tasks = json_decode($planner['tasks_accepted'] ?? '[]', true);
        $tasks[] = $booking_id;
        $stmt = $pdo->prepare("UPDATE bookings SET status = 'approved', approved_planner_id = ?, planner_name = ?, planner_mobile = ? WHERE id = ?");
        $stmt->execute([$_SESSION['user_id'], $_SESSION['name'], $planner['mobile'], $booking_id]);
        $stmt2 = $pdo->prepare("UPDATE planners SET tasks_accepted = ? WHERE user_id = ?");
        $stmt2->execute([json_encode($tasks), $_SESSION['user_id']]);
        $success = "Task accepted successfully!";
    }
}

// Get pending bookings
$pending = $pdo->query("SELECT * FROM bookings WHERE status = 'pending'")->fetchAll();
// Get accepted bookings
$stmt = $pdo->prepare("SELECT * FROM bookings WHERE approved_planner_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$accepted = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planner Dashboard - MJ Luxe Events</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .kes-badge {
            background: #e8f5e9;
            color: #2e7d32;
            padding: 3px 8px;
            border-radius: 20px;
            font-size: 0.8rem;
            margin-left: 5px;
        }
        .task-amount {
            color: #27ae60;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <h2>MJ Luxe <span>Events</span></h2>
        </div>
        <div class="nav-links">
            <span class="welcome-text">Planner: <?php echo $_SESSION['name']; ?></span>
            <a href="logout.php" class="btn-outline">Logout</a>
        </div>
    </nav>

    <div class="dashboard-container">
        <div class="dashboard-header">
            <h1><i class="fas fa-briefcase"></i> Event Planner Dashboard</h1>
            <p>Manage your availability and accept event tasks | <strong>Currency: Kenya Shillings (KES)</strong></p>
        </div>

        <?php if(isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <div class="dashboard-grid">
            <div class="dashboard-card">
                <h2><i class="fas fa-user-edit"></i> Your Profile</h2>
                <form method="POST" class="profile-form">
                    <div class="form-group">
                        <label><i class="fas fa-phone"></i> Mobile Number (Kenya)</label>
                        <input type="text" name="mobile" value="<?php echo htmlspecialchars($planner['mobile']); ?>" placeholder="+254 712 345 678">
                        <small style="color: #666;">Format: +254 XXXXXXXXX</small>
                    </div>
                    <div class="form-group checkbox">
                        <label>
                            <input type="checkbox" name="available" <?php echo $planner['is_available'] ? 'checked' : ''; ?>>
                            <i class="fas fa-check-circle"></i> Available for new events
                        </label>
                    </div>
                    <button type="submit" name="update_profile" class="btn-submit">
                        <i class="fas fa-save"></i> Update Profile
                    </button>
                </form>
            </div>

            <div class="dashboard-card">
                <h2><i class="fas fa-tasks"></i> Available Tasks</h2>
                <?php if(count($pending) > 0): ?>
                    <?php foreach($pending as $task): ?>
                        <div class="task-item">
                            <div class="task-header">
                                <strong><?php echo htmlspecialchars($task['event_name']); ?></strong>
                                <span class="status pending">Pending</span>
                            </div>
                            <div class="task-details">
                                <p><i class="fas fa-calendar"></i> Date: <?php echo $task['event_date']; ?></p>
                                <p><i class="fas fa-palette"></i> Theme: <?php echo htmlspecialchars($task['theme_colors']); ?></p>
                                <p><i class="fas fa-user"></i> Client: <?php echo htmlspecialchars($task['user_name']); ?></p>
                                <p><i class="fas fa-money-bill-wave"></i> Budget: <span class="task-amount">KES <?php echo number_format($task['amount_paid'], 2); ?></span></p>
                            </div>
                            <form method="POST">
                                <input type="hidden" name="booking_id" value="<?php echo $task['id']; ?>">
                                <button type="submit" name="accept_task" class="btn-small" <?php echo !$planner['is_available'] ? 'disabled' : ''; ?>>
                                    <i class="fas fa-check-circle"></i> Accept Task
                                </button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="no-data">No pending tasks available.</p>
                <?php endif; ?>
            </div>

            <div class="dashboard-card">
                <h2><i class="fas fa-check-double"></i> My Accepted Events</h2>
                <?php if(count($accepted) > 0): ?>
                    <?php foreach($accepted as $event): ?>
                        <div class="task-item accepted">
                            <div class="task-header">
                                <strong><?php echo htmlspecialchars($event['event_name']); ?></strong>
                                <span class="status approved">Approved</span>
                            </div>
                            <div class="task-details">
                                <p><i class="fas fa-calendar"></i> Date: <?php echo $event['event_date']; ?></p>
                                <p><i class="fas fa-user"></i> Client: <?php echo htmlspecialchars($event['user_name']); ?></p>
                                <p><i class="fas fa-money-bill-wave"></i> Budget: KES <?php echo number_format($event['amount_paid'], 2); ?></p>
                                <p><i class="fas fa-phone"></i> Contact provided after acceptance</p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="no-data">No accepted events yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>