<?php
session_start();
include('db_conn.php');

if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: dashboard.php");
    } else {
        header("Location: view_students.php");
    }
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // PREPARED STATEMENTS (SQL Injection Prevention)
    $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // Direct password check (or password_verify if hashed)
        if ($password === $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] == 'admin') {
                header("Location: dashboard.php");
            } else {
                header("Location: view_students.php");
            }
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "User not found!";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Student Management System</title>
    <!-- Linking the external CSS file here -->
    <link rel="stylesheet" href="css/login_style.css">
</head>
<body>

    <div class="login-box">
        <h2>User Login</h2>
        
        <?php if(isset($error)): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div style="text-align: left;">
                <label class="input-label">Username</label>
                <input type="text" name="username" class="input-field" placeholder="Enter your username" required>
            </div>

            <div style="text-align: left;">
                <label class="input-label">Password</label>
                <input type="password" name="password" class="input-field" placeholder="Enter your password" required>
            </div>

            <button type="submit" class="btn-submit">LOGIN</button>
        </form>
        
        <div class="footer-text">
            © 2026 Student Management Portal
        </div>
    </div>

</body>
</html>