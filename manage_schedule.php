<?php
session_start();
include("../config/db.php");

/* Protect admin page */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

/* Handle schedule assignment */
if (isset($_POST['assign_schedule'])) {

    $employee_id = $_POST['employee'];
    $day         = $_POST['day'];
    $shift_start = $_POST['shift_start'];
    $shift_end   = $_POST['shift_end'];

    $query = "INSERT INTO schedule 
              (employee_id, day, shift_start, shift_end, created_at)
              VALUES 
              ('$employee_id', '$day', '$shift_start', '$shift_end', NOW())";

    if (mysqli_query($conn, $query)) {
        $success = "Schedule assigned successfully!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

/* Fetch employees */
$employees = mysqli_query($conn, "SELECT id, fullname FROM employees WHERE role='employee'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Schedule</title>
    <link rel="stylesheet" href="manage_schedule.css">
</head>
<body>

<div class="header">Manage Employee Schedule</div>
<button class="back-btn" onclick="history.back()">← Back</button>

<div class="container">

    <?php if (isset($success)) echo "<p class='success'>$success</p>"; ?>
    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">

        <label>Select Employee</label>
        <select name="employee" required>
            <option value="">-- Select Employee --</option>
            <?php while ($row = mysqli_fetch_assoc($employees)) { ?>
                <option value="<?= $row['id']; ?>">
                    <?= htmlspecialchars($row['fullname']); ?>
                </option>
            <?php } ?>
        </select>

        <label>Day</label>
        <select name="day" required>
            <option value="">-- Select Day --</option>
            <?php
            $days = ["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday","Sunday"];
            foreach ($days as $d) {
                echo "<option value='$d'>$d</option>";
            }
            ?>
        </select>

        <label>Shift Start</label>
        <input type="time" name="shift_start" required>

        <label>Shift End</label>
        <input type="time" name="shift_end" required>

        <button type="submit" name="assign_schedule">Assign Schedule</button>

    </form>

</div>

</body>
</html>
