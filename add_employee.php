<?php
session_start();
include("../config/db.php");

/* Protect page */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

/* Handle form submission */
if (isset($_POST['add_employee'])) {

    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = $_POST['role'];

    /* Check duplicate email */
    $check = mysqli_query($conn, "SELECT id FROM employees WHERE email='$email'");

    if (mysqli_num_rows($check) > 0) {
        $error = "Email already exists!";
    } else {

        $query = "INSERT INTO employees 
        (fullname, username, email, password, role, date_created)
        VALUES ('$fullname', '$username', '$email', '$password', '$role', NOW())";

        if (mysqli_query($conn, $query)) {

    if ($role === 'admin') {
        $success = "Admin account created successfully!";
    } else {
        $success = "Employee added successfully!";
    }

} else {
    $error = "MySQL Error: " . mysqli_error($conn);
}

    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Employee</title>
    <link rel="stylesheet" href="add_employee.css">
</head>
<body>

<div class="header">Add New Employee</div>
<button class="back-btn" onclick="history.back()">← Back</button>

<div class="container">

    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <?php if (isset($success)) echo "<p style='color:green;'>$success</p>"; ?>

    <form method="POST" action="">
        <label>Full Name</label>
        <input type="text" name="fullname" required>

        <label>Username</label>
        <input type="text" name="username" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Role</label>
        <select name="role">
            <option value="employee">Employee</option>
            <option value="admin">Admin</option>
        </select>

        <button type="submit" name="add_employee">Add Employee</button>
    </form>

</div>

</body>
</html>
