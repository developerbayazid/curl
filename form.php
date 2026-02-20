<?php
session_start();

// Hardcoded credentials (for demo purpose)
$correct_username = "admin";
$correct_password = "123456";

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    unset($_SESSION['logged_in']);
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username === $correct_username && $password === $correct_password) {
        // Save login info in session
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $username;
        $message = "You are successfully logged in!";
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Form</title>
    <style>
        body { font-family: Arial; }
        form { max-width: 300px; margin: 50px auto; padding: 20px; border: 1px solid #ccc; }
        input { width: 100%; padding: 10px; margin: 5px 0; }
        .message { color: green; }
        .error { color: red; }
        .logout { text-align: right; margin: 10px; }
    </style>
</head>
<body>

<?php if (!empty($_SESSION['logged_in'])): ?>
    <div class="logout">
        <a href="form.php?logout=1">Logout</a>
    </div>
    <h2 class="message">Hello <?php echo htmlspecialchars($_SESSION['username']); ?>, you are successfully logged in!</h2>
<?php else: ?>
    <form method="POST" action="">
        <h2>Login</h2>
        <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="submit" name="login" value="Login">
    </form>
<?php endif; ?>

</body>
</html>
