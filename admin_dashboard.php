<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="admin_dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <div class="header">Admin Dashboard</div>
<div class="logout-container">
    <a href="../logout.php"  class="logout-btn">Logout</a>
</div>
        

    <div class="container">

        <div class="cards">

            <div class="card" onclick="location.href='add_employee.php'">
                <i class="fa-solid fa-user-plus fa-3x"></i>
                <h3>Add Employee</h3>
            </div>

            <div class="card" onclick="location.href='manage_schedule.php'">
                <i class="fa-solid fa-calendar-alt fa-3x"></i>
                <h3>Manage Schedule</h3>
            </div>

            <div class="card" onclick="location.href='assign_task.php'">
                <i class="fa-solid fa-tasks fa-3x"></i>
                <h3>Assign Task</h3>
            </div>

            <div class="card" onclick="location.href='view_attendance.php'">
                <i class="fa-solid fa-list-check fa-3x"></i>
                <h3>View Attendance</h3>
            </div>

        </div>

    </div>

</body>
</html>
