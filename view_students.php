<?php
session_start();
include('db_conn.php');

// Kama haja-login, arudi login
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

$query = "SELECT * FROM students";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="google" content="notranslate">
    <title>Student Records</title>
    <!-- Unaweza kuweka link ya CSS yako hapa -->
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f9f9f9; }
        .nav-bar { display: flex; justify-content: space-between; margin-bottom: 20px; align-items: center; }
        .btn-nav { padding: 10px 20px; text-decoration: none; color: white; border-radius: 4px; font-weight: bold; }
        .btn-dash { background: #3498db; }
        .btn-add { background: #2ecc71; }
        .btn-pdf { background: #e74c3c; border: none; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; background: white; margin-top: 10px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #2c3e50; color: white; }
        .student-img { width: 50px; height: 50px; border-radius: 50%; object-fit: cover; }
        .action-btn { padding: 5px 10px; text-decoration: none; color: white; border-radius: 3px; font-size: 12px; margin-right: 5px; }
        .edit { background: #f39c12; }
        .delete { background: #c0392b; }
        
        /* Hii inaficha batani wakati wa kutoa PDF/Print */
        @media print {
            .nav-bar, .action-btn, th:last-child, td:last-child { display: none !important; }
            body { background: white; padding: 0; }
        }
    </style>
</head>
<body>

    <h1 style="text-align: center; color: #2c3e50;">STUDENT RECORDS</h1>

    <!-- Hapa ndipo batani zilipo na sasa hivi ZITAFANYA KAZI direct -->
    <div class="nav-bar">
        <a href="dashboard.php" class="btn-nav btn-dash">🏠 Dashboard</a>
        
        <!-- Batani ya PDF tuliyoizungumzia -->
        <button onclick="window.print()" class="btn-nav btn-pdf">📥 DOWNLOAD PDF REPORT</button>
        
        <a href="add_student.php" class="btn-nav btn-add">+ Add New Student</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Photo</th>
                <th>Full Name</th>
                <th>Course</th>
                <th>Phone</th>
                <th>GPA</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><img src="<?php echo $row['photo']; ?>" class="student-img" onerror="this.src='uploads/default.png'"></td>
                <td><?php echo $row['fullname']; ?></td>
                <td><?php echo $row['course']; ?></td>
                <td><?php echo $row['phone']; ?></td>
                <td><?php echo $row['gpa']; ?></td>
                <td>
                    <a href="edit_student.php?id=<?php echo $row['id']; ?>" class="action-btn edit">Edit</a>
                    <a href="delete_student.php?id=<?php echo $row['id']; ?>" class="action-btn delete" onclick="return confirm('Are you sure you want to delete this record?')">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

</body>
</html>