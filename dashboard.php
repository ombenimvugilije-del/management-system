<?php
session_start();
include('db_conn.php');

// Usalama: Kama haja-login, arudishwe login.php
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

// Vuta idadi ya wanafunzi
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM students");
$data = mysqli_fetch_assoc($result);
$total_students = $data['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 40px; text-align: center; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .card { background: #3498db; color: white; padding: 20px; border-radius: 5px; display: inline-block; width: 200px; margin: 20px 0; }
        .btn { display: inline-block; padding: 12px 24px; color: white; text-decoration: none; border-radius: 4px; font-weight: bold; margin: 10px; }
        .btn-view { background: #2c3e50; }
        .btn-add { background: #2ecc71; }
        .btn-logout { background: #e74c3c; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Welcome to Student Management Dashboard</h2>
        <p>Logged in as: <strong><?php echo $_SESSION['role']; ?></strong></p>
        
        <div class="card">
            <h3>Total Students</h3>
            <p style="font-size: 24px; font-weight: bold; margin: 5px 0;"><?php echo $total_students; ?></p>
        </div>

        <div style="margin-top: 20px;">
            <!-- HIZI LINK NDIO ZINAFANYA NAVIGATION IWE SAHIHI -->
            <a href="view_students.php" class="btn btn-view">📁 VIEW STUDENT RECORDS</a>
            <a href="add_student.php" class="btn btn-add">➕ ADD NEW STUDENT</a>
            <a href="logout.php" class="btn btn-logout">🚪 LOGOUT</a>
        </div>
    </div>
</body>
</html>
                        
            
            

            

        
        


    
