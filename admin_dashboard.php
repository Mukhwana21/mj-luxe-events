<?php require_once 'config.php';
requireAdmin();

// Get all users
$users = $pdo->query("SELECT * FROM users")->fetchAll();
// Get all bookings
$bookings = $pdo->query("SELECT * FROM bookings ORDER BY created_at DESC")->fetchAll();
// Get all planners
$planners = $pdo->query("SELECT p.*, u.name FROM planners p JOIN users u ON p.user_id = u.id")->fetchAll();

// Calculate total revenue in KES
$total_revenue = 0;
foreach($bookings as $booking) {
    $total_revenue += $booking['amount_paid'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - MJ Luxe Events</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .kes-amount {
            color: #27ae60;
            font-weight: bold;
        }
        .stat-card h3 {
            font-size: 2rem;
            color: #0b5e6b;
        }
        .currency-badge {
            background: #f0fafd;
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 0.75rem;
            margin-left: 5px;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <h2>MJ Luxe <span>Events</span> <span class="admin-badge">Admin</span></h2>
        </div>
        <div class="nav-links">
            <span class="welcome-text">Admin: <?php echo $_SESSION['name']; ?></span>
            <a href="logout.php" class="btn-outline">Logout</a>
        </div>
    </nav>

    <div class="dashboard-container">
        <div class="dashboard-header">
            <h1><i class="fas fa-chalkboard-user"></i> Admin Control Hub</h1>
            <p>Manage users, bookings, and event planners | Currency: <strong>Kenya Shillings (KES)</strong></p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-users"></i>
                <h3><?php echo count($users); ?></h3>
                <p>Total Users</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-calendar-alt"></i>
                <h3><?php echo count($bookings); ?></h3>
                <p>Total Bookings</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-chart-line"></i>
                <h3>KES <?php echo number_format($total_revenue, 2); ?></h3>
                <p>Total Revenue (KES)</p>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="dashboard-card full-width">
                <h2><i class="fas fa-users"></i> System Users</h2>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Joined</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach($users as $user): ?>
                            <tr><td><?php echo $user['id']; ?></td>
                                <td><?php echo htmlspecialchars($user['name']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><span class="role-badge <?php echo $user['role']; ?>"><?php echo $user['role']; ?></span></td>
                                <td><?php echo $user['created_at']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="dashboard-card full-width">
                <h2><i class="fas fa-calendar-check"></i> All Bookings (Amounts in KES)</h2>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr><th>ID</th><th>Client</th><th>Event</th><th>Date</th><th>Theme</th><th>Amount (KES)</th><th>Status</th><th>Planner</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach($bookings as $booking): ?>
                            <tr>
                                <td><?php echo $booking['id']; ?></td>
                                <td><?php echo htmlspecialchars($booking['user_name']); ?></td>
                                <td><?php echo htmlspecialchars($booking['event_name']); ?></td>
                                <td><?php echo $booking['event_date']; ?></td>
                                <td><?php echo htmlspecialchars($booking['theme_colors']); ?></td>
                                <td class="kes-amount">KES <?php echo number_format($booking['amount_paid'], 2); ?></td>
                                <td><span class="status <?php echo $booking['status']; ?>"><?php echo $booking['status']; ?></span></td>
                                <td><?php echo $booking['planner_name'] ?: 'Not assigned'; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="dashboard-card full-width">
                <h2><i class="fas fa-briefcase"></i> Event Planners</h2>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr><th>Name</th><th>Mobile (Kenya)</th><th>Availability</th><th>Tasks Accepted</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach($planners as $planner): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($planner['name']); ?></td>
                                <td><?php echo $planner['mobile'] ?: 'Not set'; ?></td>
                                <td><span class="status <?php echo $planner['is_available'] ? 'approved' : 'pending'; ?>"><?php echo $planner['is_available'] ? 'Available' : 'Busy'; ?></span></td>
                                <td><?php echo count(json_decode($planner['tasks_accepted'] ?? '[]')); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>