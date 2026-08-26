<?php
session_start();
include('db_conn.php');

// Security: Only admin can access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$message = "";

// 1. Fetch current student data
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $_POST['fullname'];
    $gender   = $_POST['gender'];
    $course   = $_POST['course'];
    $email    = $_POST['email'];
    $phone    = $_POST['phone'];
    $gpa      = $_POST['gpa'];
    
    // Default image is the current one
    $final_photo = $student['photo'];

    // 2. Handle Photo Update
    if (!empty($_FILES['photo']['name'])) {
        $target_dir = "uploads/";
        $new_photo_name = time() . "_" . basename($_FILES['photo']['name']);
        $target_file = $target_dir . $new_photo_name;

        if (move_uploaded_file($_FILES['photo']['tmp_name'], $target_file)) {
            // Delete old file to save space
            if (file_exists($student['photo'])) {
                unlink($student['photo']); 
            }
            $final_photo = $target_file;
        }
    }

    // 3. Update Database using Prepared Statements
    $update_stmt = $conn->prepare("UPDATE students SET fullname=?, gender=?, course=?, email=?, phone=?, gpa=?, photo=? WHERE id=?");
    $update_stmt->bind_param("sssssdsi", $fullname, $gender, $course, $email, $phone, $gpa, $final_photo, $id);

    if ($update_stmt->execute()) {
        header("Location: view_students.php?msg=UpdatedSuccessfully");
        exit();
    } else {
        $message = "Update failed: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student | Management System</title>
    <link rel="stylesheet" href="css/student_style.css">
    <style>
        .current-photo-preview {
            width: 100px;
            height: 100px;
            border-radius: 8px;
            border: 2px solid #ddd;
            margin-bottom: 10px;
            object-fit: cover;
        }
    </style>
</head>
<body>

    <div class="form-card">
        <h2>Update Student Record</h2>
        
        <?php if($message): ?>
            <p style="color: red; text-align: center;"><?php echo $message; ?></p>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data">
            
            <div class="input-group">
                <label class="input-label">Full Name</label>
                <input type="text" name="fullname" class="input-field" value="<?php echo $student['fullname']; ?>" required>
            </div>

            <div class="input-group">
                <label class="input-label">Gender</label>
                <select name="gender" class="input-field" required>
                    <option value="Male" <?php if($student['gender'] == 'Male') echo 'selected'; ?>>Male</option>
                    <option value="Female" <?php if($student['gender'] == 'Female') echo 'selected'; ?>>Female</option>
                </select>
            </div>

            <div class="input-group">
                <label class="input-label">Course</label>
                <select name="course" class="input-field" required>
                    <option value="Bachelor of Computer Science" <?php if($student['course'] == 'Bachelor of Computer Science') echo 'selected'; ?>>Bachelor of Computer Science</option>
                    <option value="Bachelor of Information Technology" <?php if($student['course'] == 'Bachelor of Information Technology') echo 'selected'; ?>>Bachelor of Information Technology</option>
                    <option value="Bachelor of Business Administration" <?php if($student['course'] == 'Bachelor of Business Administration') echo 'selected'; ?>>Bachelor of Business Administration</option>
                </select>
            </div>

            <div class="input-group">
                <label class="input-label">Email Address</label>
                <input type="email" name="email" class="input-field" value="<?php echo $student['email']; ?>" required>
            </div>

            <div class="input-group">
                <label class="input-label">Phone Number</label>
                <input type="text" name="phone" class="input-field" value="<?php echo $student['phone']; ?>" required>
            </div>

            <div class="input-group">
                <label class="input-label">GPA</label>
                <input type="number" step="0.01" name="gpa" class="input-field" value="<?php echo $student['gpa']; ?>" required>
            </div>

            <div class="input-group">
                <label class="input-label">Current Photo</label><br>
                <img src="<?php echo $student['photo']; ?>" class="current-photo-preview"><br>
                <label class="input-label">Upload New Photo (Optional)</label>
                <input type="file" name="photo" class="input-field" accept="image/*">
            </div>

            <button type="submit" class="btn-submit">UPDATE STUDENT</button>
            
            <div class="footer-text">
                <a href="view_students.php">Cancel and Go Back</a>
            </div>
        </form>
    </div>

</body>
</html>