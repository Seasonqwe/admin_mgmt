<?php
session_start();
include("../config/db.php");

/* Protect admin page */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

/* Fetch attendance records */
$query = "
SELECT 
    employees.fullname,
    attendance.attendance_date,
    attendance.check_in,
    attendance.check_out,
    attendance.status
FROM attendance
JOIN employees ON attendance.employee_id = employees.id
ORDER BY attendance.attendance_date DESC
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Attendance</title>
    <link rel="stylesheet" href="view_attendance.css">
</head>
<body>

<div class="header">Employee Attendance</div>
<button class="back-btn" onclick="history.back()">← Back</button>

<div class="container">

    <h2>Attendance Records</h2>

    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <tr>
            <th>Employee Name</th>
            <th>Date</th>
            <th>Check-in</th>
            <th>Check-out</th>
            <th>Status</th>
        </tr>

        <?php if (mysqli_num_rows($result) > 0) { ?>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?= htmlspecialchars($row['fullname']); ?></td>
                <td><?= $row['attendance_date']; ?></td>
                <td><?= $row['check_in'] ?? '--'; ?></td>
                <td><?= $row['check_out'] ?? '--'; ?></td>
                <td><?= $row['status']; ?></td>
            </tr>
            <?php } ?>

        <?php } else { ?>
            <tr>
                <td colspan="5">No attendance records found.</td>
            </tr>
        <?php } ?>
    </table>

</div>

</body>
</html>
