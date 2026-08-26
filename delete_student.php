<?php
session_start();
include('db_conn.php');

// 1. Security Check: Only Admin can delete
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// 2. Get the ID from the URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // 3. First, get the photo path to delete the file from the folder
    $get_photo = $conn->prepare("SELECT photo FROM students WHERE id = ?");
    $get_photo->bind_param("i", $id);
    $get_photo->execute();
    $result = $get_photo->get_result();
    $student = $result->fetch_assoc();

    // Delete the actual photo file from the 'uploads' folder
    if ($student && file_exists($student['photo'])) {
        unlink($student['photo']);
    }

    // 4. Delete the record from the database (CRUD - Delete)
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // Redirect back to view page with success message
        header("Location: view_students.php?msg=DeletedSuccessfully");
    } else {
        echo "Error deleting record: " . $conn->error;
    }
    $stmt->close();
} else {
    header("Location: view_students.php");
}
?>