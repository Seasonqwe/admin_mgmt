<?php
session_start();
include("../config/db.php");

/* Protect page */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

/* Handle task assignment */
if (isset($_POST['assign_task'])) {

    $employee_id = $_POST['employee'];
    $task_title  = $_POST['task_title'];
    $task_desc   = $_POST['task_desc'];
    $due_date    = $_POST['due_date'];
    $status      = $_POST['status'];

    $query = "INSERT INTO tasks 
              (employee_id, task_title, task_desc, due_date, status, created_at)
              VALUES 
              ('$employee_id', '$task_title', '$task_desc', '$due_date', '$status', NOW())";

    if (mysqli_query($conn, $query)) {
        $success = "Task assigned successfully!";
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
    <title>Assign Task</title>
    <link rel="stylesheet" href="assign_task.css">
</head>
<body>

<div class="header">Assign Task to Employee</div>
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

        <label>Task Title</label>
        <input type="text" name="task_title" required>

        <label>Task Description</label>
        <textarea name="task_desc" required></textarea>

        <label>Due Date</label>
        <input type="date" name="due_date" required>

        <label>Status</label>
        <select name="status">
            <option value="Pending">Pending</option>
            <option value="Completed">Completed</option>
        </select>

        <button type="submit" name="assign_task">Assign Task</button>

    </form>
</div>

</body>
</html>
