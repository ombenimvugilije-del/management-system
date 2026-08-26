<?php
include('db_conn.php');

if(isset($_POST['update'])) {
    $id = $_POST['id'];
    $fullname = $_POST['fullname'];
    $course = $_POST['course'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    // Check kama ameweka picha mpya
    if(!empty($_FILES['new_photo']['name'])) {
        $photo_name = "STU_" . time() . "_" . $_FILES['new_photo']['name'];
        move_uploaded_file($_FILES['new_photo']['tmp_name'], "uploads/" . $photo_name);
        
        // Update pamoja na picha
        $query = "UPDATE students SET fullname='$fullname', course='$course', email='$email', phone='$phone', photo='$photo_name' WHERE id=$id";
    } else {
        // Update bila kubadili picha
        $query = "UPDATE students SET fullname='$fullname', course='$course', email='$email', phone='$phone' WHERE id=$id";
    }

    if(mysqli_query($conn, $query)) {
        echo "<script>alert('Record updated!'); window.location='dashboard.php';</script>";
    } else {
        echo "Update failed: " . mysqli_error($conn);
    }
}
?>