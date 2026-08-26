<?php
// 1. Unganisha na Database
include('db_conn.php');

if (isset($_POST['submit'])) {
    
    // 2. Kuchukua data kutoka kwenye Form (Tumeondoa reg_number hapa)
    $fullname   = $_POST['fullname'];
    $course     = $_POST['course'];
    $gender     = $_POST['gender'];
    $email      = $_POST['email'];
    $phone      = $_POST['phone'];

    // 3. Kushughulikia Picha
    $photo_name = $_FILES['photo']['name'];
    $photo_tmp  = $_FILES['photo']['tmp_name'];
    $photo_size = $_FILES['photo']['size'];
    $photo_ext  = strtolower(pathinfo($photo_name, PATHINFO_EXTENSION));
    
    $allowed_ext = array("jpg", "jpeg", "png");

    if (in_array($photo_ext, $allowed_ext)) {
        if ($photo_size < 2000000) { 
            
            $new_photo_name = "STU_" . time() . "." . $photo_ext;
            $upload_path = "uploads/" . $new_photo_name;

            // 4. SQL Imerekebishwa (Imeondolewa reg_number ili ifanane na Database yako)
            $stmt = $conn->prepare("INSERT INTO students (fullname, gender, course, email, phone, photo) VALUES (?, ?, ?, ?, ?, ?)");
            // Tuna bind "ssssss" (String 6) badala ya 7
            $stmt->bind_param("ssssss", $fullname, $gender, $course, $email, $phone, $new_photo_name);

            if ($stmt->execute()) {
                if (move_uploaded_file($photo_tmp, $upload_path)) {
                    echo "<script>
                            alert('SUCCESS: Student registered professionally!');
                            window.location='dashboard.php';
                          </script>";
                } else {
                    echo "<script>alert('ERROR: Could not upload photo.'); window.history.back();</script>";
                }
            } else {
                echo "Database Error: " . $stmt->error;
            }
            $stmt->close();

        } else {
            echo "<script>alert('ERROR: Photo is too large!'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('ERROR: Invalid file format.'); window.history.back();</script>";
    }
}
$conn->close();
?>








