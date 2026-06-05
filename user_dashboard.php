<?php require_once 'config.php';
requireLogin();

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['book_event'])) {
    $event_name = $_POST['event_name'];
    $event_date = $_POST['event_date'];
    $theme_colors = $_POST['theme_colors'];
    $amount = $_POST['amount'];
    $receipt_no = 'MJL' . time() . rand(100, 999);
    
    $stmt = $pdo->prepare("INSERT INTO bookings (user_id, user_name, event_name, event_date, theme_colors, amount_paid, currency, receipt_no, status) VALUES (?, ?, ?, ?, ?, ?, 'KES', ?, 'pending')");
    $stmt->execute([$_SESSION['user_id'], $_SESSION['name'], $event_name, $event_date, $theme_colors, $amount, $receipt_no]);
    $success = "Event booked successfully! Receipt #: $receipt_no";
}

// Get user bookings
$stmt = $pdo->prepare("SELECT * FROM bookings WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$bookings = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - MJ Luxe Events</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .currency-symbol {
            font-weight: bold;
            color: #0b5e6b;
        }
        .amount-display {
            font-size: 1.2em;
            color: #2ecc71;
        }
        .budget-note {
            font-size: 0.85em;
            color: #666;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <h2>MJ Luxe <span>Events</span></h2>
        </div>
        <div class="nav-links">
            <span class="welcome-text">Welcome, <?php echo $_SESSION['name']; ?></span>
            <a href="logout.php" class="btn-outline">Logout</a>
        </div>
    </nav>

    <div class="dashboard-container">
        <div class="dashboard-header">
            <h1><i class="fas fa-calendar-check"></i> My Dashboard</h1>
            <p>Plan and manage your luxury events in <strong>Kenya Shillings (KES)</strong></p>
        </div>

        <?php if(isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <div class="dashboard-grid">
            <div class="dashboard-card">
                <h2><i class="fas fa-plus-circle"></i> Book New Event</h2>
                <form method="POST" class="booking-form">
                    <div class="form-group">
                        <label>Event Name</label>
                        <input type="text" name="event_name" required placeholder="e.g., Wedding, Birthday, Gala">
                    </div>
                    <div class="form-group">
                        <label>Event Date</label>
                        <input type="date" name="event_date" required>
                    </div>
                    <div class="form-group">
                        <label>Theme Colors</label>
                        <input type="text" name="theme_colors" placeholder="e.g., Gold & Ivory, Rose Gold">
                    </div>
                    <div class="form-group">
                        <label>Budget Amount <span class="currency-symbol">(KES - Kenya Shillings)</span></label>
                        <input type="number" name="amount" required step="0.01" placeholder="Enter amount in KES">
                        <div class="budget-note">
                            <i class="fas fa-info-circle"></i> Example: 150,000 KES for a standard event
                        </div>
                    </div>
                    <button type="submit" name="book_event" class="btn-submit">
                        <i class="fas fa-shopping-cart"></i> Book & Pay Now
                    </button>
                </form>
            </div>

            <div class="dashboard-card">
                <h2><i class="fas fa-history"></i> My Bookings</h2>
                <?php if(count($bookings) > 0): ?>
                    <?php foreach($bookings as $booking): ?>
                        <div class="booking-item">
                            <div class="booking-header">
                                <strong><?php echo htmlspecialchars($booking['event_name']); ?></strong>
                                <span class="status <?php echo $booking['status']; ?>"><?php echo $booking['status']; ?></span>
                            </div>
                            <div class="booking-details">
                                <p><i class="fas fa-calendar"></i> Date: <?php echo $booking['event_date']; ?></p>
                                <p><i class="fas fa-palette"></i> Theme: <?php echo htmlspecialchars($booking['theme_colors']); ?></p>
                                <p><i class="fas fa-money-bill-wave"></i> Amount: <strong class="amount-display">KES <?php echo number_format($booking['amount_paid'], 2); ?></strong></p>
                                <p><i class="fas fa-receipt"></i> Receipt: <?php echo $booking['receipt_no']; ?></p>
                                <?php if($booking['planner_name']): ?>
                                    <p><i class="fas fa-user-check"></i> Planner: <?php echo $booking['planner_name']; ?> (<?php echo $booking['planner_mobile']; ?>)</p>
                                <?php endif; ?>
                            </div>
                            <button onclick="generateReceipt(<?php echo $booking['id']; ?>)" class="btn-small">
                                <i class="fas fa-print"></i> Generate Receipt
                            </button>
                            <div id="receipt-<?php echo $booking['id']; ?>" class="receipt-modal" style="display:none;">
                                <div class="receipt-content">
                                    <h3>MJ Luxe Events</h3>
                                    <p><strong>Receipt #:</strong> <?php echo $booking['receipt_no']; ?></p>
                                    <p><strong>Client:</strong> <?php echo $booking['user_name']; ?></p>
                                    <p><strong>Event:</strong> <?php echo $booking['event_name']; ?></p>
                                    <p><strong>Date:</strong> <?php echo $booking['event_date']; ?></p>
                                    <p><strong>Theme:</strong> <?php echo $booking['theme_colors']; ?></p>
                                    <p><strong>Amount Paid:</strong> KES <?php echo number_format($booking['amount_paid'], 2); ?></p>
                                    <p><strong>Currency:</strong> Kenyan Shilling (KES)</p>
                                    <hr>
                                    <p><em>Thank you for choosing MJ Luxe Events!</em></p>
                                    <button onclick="closeReceipt(<?php echo $booking['id']; ?>)" class="btn-small">Close</button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="no-data">No bookings yet. Create your first event!</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
    function generateReceipt(id) {
        document.getElementById('receipt-' + id).style.display = 'flex';
    }
    function closeReceipt(id) {
        document.getElementById('receipt-' + id).style.display = 'none';
    }
    </script>
</body>
</html>