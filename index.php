<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MJ Luxe Events - Luxury Event Planning</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <h2>MJ Luxe <span>Events</span></h2>
        </div>
        <div class="nav-links">
            <?php if(isset($_SESSION['user_id'])): ?>
                <span class="welcome-text">Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></span>
                <a href="dashboard.php" class="btn-primary">Dashboard</a>
                <a href="logout.php" class="btn-outline">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn-outline">Login</a>
                <a href="signup.php" class="btn-primary">Sign Up</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="hero-section">
        <div class="hero-content">
            <h1>Create Unforgettable <span class="highlight">Luxury Events</span></h1>
            <p>Experience world-class event planning with MJ Luxe Events. From intimate gatherings to grand celebrations, we bring your vision to life.</p>
            <div class="hero-buttons">
                <a href="signup.php" class="btn-large">Get Started</a>
                <a href="#features" class="btn-large-outline">Learn More</a>
            </div>
        </div>
    </div>

    <div class="features-section" id="features">
        <h2>Why Choose MJ Luxe Events?</h2>
        <div class="features-grid">
            <div class="feature-card">
                <i class="fas fa-calendar-alt"></i>
                <h3>Easy Booking</h3>
                <p>Book your event in minutes with our streamlined process</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-palette"></i>
                <h3>Custom Themes</h3>
                <p>Choose your perfect color scheme and theme</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-credit-card"></i>
                <h3>Secure Payments</h3>
                <p>Safe and secure payment processing</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-chart-line"></i>
                <h3>Real-time Updates</h3>
                <p>Track your event progress instantly</p>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 MJ Luxe Events. All rights reserved.  We bring the event to you</p>
    </footer>
</body>
</html>