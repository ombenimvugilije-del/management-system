<?php
// 1. Start the session to check if user is already logged in
session_start();

// 2. Redirect to dashboard if user is already authenticated
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: dashboard.php");
        exit();
    } else {
        header("Location: view_students.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | Student Management System</title>
    <link rel="stylesheet" href="css/login_style.css">
    <style>
        body {
            background-color: #f4f7f6;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .hero-container {
            text-align: center;
            background: #ffffff;
            padding: 50px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            max-width: 600px;
            width: 90%;
        }
        .hero-container h1 {
            color: #2c3e50;
            font-size: 32px;
            margin-bottom: 10px;
            text-transform: uppercase;
        }
        .btn-get-started {
            display: inline-block;
            background: #2c3e50;
            color: #ffffff;
            padding: 15px 40px;
            text-decoration: none;
            border-radius: 30px;
            font-weight: bold;
            font-size: 18px;
            transition: 0.3s ease;
        }
        .btn-get-started:hover {
            background: #1a252f;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

    <div class="hero-container">
        <div style="font-size: 50px; margin-bottom: 20px;">🎓</div>
        <h1>Student Management System</h1>
        <p>
            A secure and efficient platform to manage student academic records, 
            track performance, and generate comprehensive reports.
        </p>
        <a href="login.php" class="btn-get-started">GET STARTED</a>
        
        <p style="margin-top: 20px; font-size: 12px; color: #bdc3c7;">
            © 2026 Academic Management Portal
        </p>
    </div>

</body>
</html>