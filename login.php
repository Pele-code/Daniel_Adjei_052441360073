<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Handle Login Logic
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (isset($_SESSION['stored_user'])) {
        $storedUser = $_SESSION['stored_user'];

        if ($email === $storedUser['email'] && $password === $storedUser['password']) {
            $_SESSION['is_logged_in'] = true;
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid credentials. Please try again.";
        }
    } else {
        $error = "No user found. Please register first.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | AttendancePlus</title>
    <link rel="stylesheet" href="css/style.css">
   
</head>
<body class="auth-page-wrapper">
    <header style="width: 100%;">
        <div class="logo">ATTENDANCE<span style="color:#38bdf8;">+</span></div>
        <nav>
            <ul>
                <li><a href="index.html">Home</a></li>
                <li><a href="register.php">Register</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <h2>Student Login</h2>
        <p style="color: #64748b; margin-bottom: 20px;">Welcome back! Please sign in.</p>
        
        <?php if(isset($error)): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" class="master-btn">Sign In</button>
        </form>

        <div style="margin-top: 25px; font-size: 0.9rem; color: #475569;">
            Don't have an account? <a href="register.php" style="color: #0284c7; text-decoration: none; font-weight: bold;">Register Now</a>
        </div>
    </div>
</body>
</html>