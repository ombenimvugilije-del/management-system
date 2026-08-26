<?php
session_start();
include('db_conn.php');

// 1. Session Authentication: Only Admin can access this page
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$message = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 2. Form Validation: Basic sanitization
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $gender   = mysqli_real_escape_string($conn, $_POST['gender']);
    $course   = mysqli_real_escape_string($conn, $_POST['course']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $phone    = mysqli_real_escape_string($conn, $_POST['phone']);
    $gpa      = mysqli_real_escape_string($conn, $_POST['gpa']);

    // 3. Student Photo Upload
    $photo_name = $_FILES['photo']['name'];
    $target_dir = "uploads/";
    $target_file = $target_dir . time() . "_" . basename($photo_name); // Unique name to avoid overwrite

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    } else {
        // 4. SQL Injection Prevention: Prepared Statements
        $stmt = $conn->prepare("INSERT INTO students (fullname, gender, course, email, phone, gpa, photo) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssds", $fullname, $gender, $course, $email, $phone, $gpa, $target_file);

        if ($stmt->execute()) {
            if (move_uploaded_file($_FILES['photo']['tmp_name'], $target_file)) {
                // 5. Email Notification Simulation
                $message = "Student registered successfully! A notification email has been simulated to: $email";
            } else {
                $message = "Student registered, but photo upload failed.";
            }
        } else {
            $error = "Error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student | Student Management System</title>
    <link rel="stylesheet" href="css/login_style.css">
    <style>
        /* Small adjustments to fit more fields */
        .login-box { max-width: 500px; margin: 50px auto; }
        .input-group { text-align: left; margin-bottom: 15px; }
        select.input-field { width: 100%; background: white; }
    </style>
</head>
<body>

    <div class="login-box">
        <h2>Register New Student</h2>
        
        <?php if($message): ?>
            <p style="color: green; background: #e8f5e9; padding: 10px; border-radius: 5px; font-size: 14px;"><?php echo $message; ?></p>
        <?php endif; ?>

        <?php if($error): ?>
            <p class="error-msg"><?php echo $error; ?></p>
        <?php endif; ?>

        <form action="add_student.php" method="POST" enctype="multipart/form-data">
            
            <div class="input-group">
                <label class="input-label">Full Name</label>
                <input type="text" name="fullname" class="input-field" placeholder="e.g., Juma Hamisi" required>
            </div>

            <div class="input-group">
                <label class="input-label">Gender</label>
                <select name="gender" class="input-field" required>
                    <option value="">Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
            </div>

            <div class="input-group">
                <label class="input-label">Course</label>
                <input type="text" name="course" class="input-field" placeholder="e.g., Computer Science" required>
            </div>

            <div class="input-group">
                <label class="input-label">Email Address</label>
                <input type="email" name="email" class="input-field" placeholder="student@example.com" required>
            </div>

            <div class="input-group">
                <label class="input-label">Phone Number</label>
                <input type="text" name="phone" class="input-field" placeholder="e.g., 0712345678" required>
            </div>

            <div class="input-group">
                <label class="input-label">Initial GPA</label>
                <input type="number" step="0.01" min="0" max="5" name="gpa" class="input-field" placeholder="0.00" required>
            </div>

            <div class="input-group">
                <label class="input-label">Student Photo</label>
                <input type="file" name="photo" class="input-field" accept="image/*" required>
            </div>

            <button type="submit" class="btn-submit">REGISTER STUDENT</button>
            
            <div class="footer-text">
                <a href="dashboard.php">← Back to Dashboard</a>
            </div>
        </form>
    </div>

</body>
</html>