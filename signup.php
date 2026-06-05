<?php require_once 'config.php';
if(isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);
    $role = $_POST['role'];
    
    // Check if email exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if($stmt->fetch()) {
        $error = "Email already registered!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        if($stmt->execute([$name, $email, $password, $role])) {
            $user_id = $pdo->lastInsertId();
            if($role == 'event_planner') {
                $stmt2 = $pdo->prepare("INSERT INTO planners (user_id, mobile, is_available) VALUES (?, ?, ?)");
                $stmt2->execute([$user_id, '', 0]);
            }
            $_SESSION['user_id'] = $user_id;
            $_SESSION['name'] = $name;
            $_SESSION['email'] = $email;
            $_SESSION['role'] = $role;
            header('Location: dashboard.php');
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - MJ Luxe Events</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h2>Create Account</h2>
                <p>Join MJ Luxe Events today</p>
            </div>
            <?php if(isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            <form method="POST" class="auth-form" id="signupForm">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Full Name</label>
                    <input type="text" name="name" required placeholder="Enter your full name">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email Address</label>
                    <input type="email" name="email" required placeholder="Enter your email">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Password</label>
                    <input type="password" name="password" id="password" required placeholder="Create a password">
                    <div class="password-strength" id="strengthMsg"></div>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-briefcase"></i> Register as</label>
                    <select name="role" required>
                        <option value="user">Event Client</option>
                        <option value="event_planner">Event Planner</option>
                    </select>
                </div>
                <button type="submit" class="btn-submit">Sign Up</button>
            </form>
            <div class="auth-footer">
                <p>Already have an account? <a href="login.php">Login</a></p>
            </div>
        </div>
    </div>

    <script>
    document.getElementById('password').addEventListener('input', function(e) {
        const pwd = e.target.value;
        let strength = 'Weak';
        let color = '#e74c3c';
        if(pwd.length >= 8 && /[A-Z]/.test(pwd) && /[0-9]/.test(pwd) && /[^A-Za-z0-9]/.test(pwd)) {
            strength = 'Strong';
            color = '#27ae60';
        } else if(pwd.length >= 6 && (/[A-Z]/.test(pwd) || /[0-9]/.test(pwd))) {
            strength = 'Medium';
            color = '#f39c12';
        }
        document.getElementById('strengthMsg').innerHTML = `Password Strength: <span style="color: ${color}">${strength}</span>`;
    });
    </script>
</body>
</html>