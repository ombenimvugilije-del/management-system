<?php
session_start();
include('db_conn.php');

// Ulinzi
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$query = "SELECT * FROM students";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <title>Ripoti ya Wanafunzi - PDF</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; margin: 40px; color: #333; }
        .report-header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 30px; }
        .report-header h1 { margin: 0; text-transform: uppercase; font-size: 22px; }
        .report-header p { margin: 5px 0; font-size: 14px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #999; padding: 10px; text-align: left; font-size: 13px; }
        th { background-color: #f2f2f2; }
        
        .gpa-bold { font-weight: bold; color: #2c3e50; }
        .footer { margin-top: 50px; text-align: right; font-style: italic; font-size: 12px; }
        
        /* Hii inaficha batani wakati wa ku-print */
        @media print {
            .no-print { display: none; }
            body { margin: 0; }
        }
    </style>
</head>
<body>

    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #27ae60; color: white; border: none; cursor: pointer; border-radius: 5px;">
            🖨️ Pakua Ripoti (Save as PDF)
        </button>
        <a href="dashboard.php" style="margin-left: 10px; text-decoration: none; color: #333;">Rudi Dashboard</a>
    </div>

    <div class="report-header">
        <h1>Student Management System</h1>
        <p>Ripoti Rasmi ya Orodha ya Wanafunzi</p>
        <p>Tarehe: <?php echo date('d-m-Y'); ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>S/N</th>
                <th>Reg ID</th>
                <th>Jina Kamili</th>
                <th>Jinsia</th>
                <th>Kozi</th>
                <th>Email</th>
                <th>GPA</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $sn = 1;
            while($row = mysqli_fetch_assoc($result)) { 
            ?>
            <tr>
                <td><?php echo $sn++; ?></td>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['fullname']; ?></td>
                <td><?php echo $row['gender']; ?></td>
                <td><?php echo $row['course']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td class="gpa-bold"><?php echo number_format($row['gpa'], 2); ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <div class="footer">
        <p>Ripoti imetolewa na: <?php echo $_SESSION['username']; ?> (Admin)</p>
    </div>

    <script>
        // window.print(); // Ukiondoa alama ya // hapa, itafungua print yenyewe ikishafunguka
    </script>

</body>
</html>