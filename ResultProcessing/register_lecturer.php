<?php
session_start();
require_once 'includes/db.php';

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin/index.php");
    } elseif ($_SESSION['role'] == 'lecturer') {
        header("Location: lecturer/index.php");
    } else {
        header("Location: student/index.php");
    }
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    $name = $conn->real_escape_string($_POST['name']);
    $employee_id = $conn->real_escape_string($_POST['employee_id']);
    $department = $conn->real_escape_string($_POST['department']);

    $check_sql = "SELECT id FROM users WHERE username = '$username' OR email = '$email'";
    $check_res = $conn->query($check_sql);
    
    $check_emp = "SELECT id FROM lecturers WHERE employee_id = '$employee_id'";
    $check_emp_res = $conn->query($check_emp);

    if ($check_res->num_rows > 0) {
        $error = 'Username or email already exists.';
    } elseif ($check_emp_res->num_rows > 0) {
        $error = 'Employee ID already exists.';
    } else {
        $conn->begin_transaction();
        try {
            $sql1 = "INSERT INTO users (username, password, role, email) VALUES ('$username', '$password', 'lecturer', '$email')";
            $conn->query($sql1);
            $user_id = $conn->insert_id;

            $sql2 = "INSERT INTO lecturers (user_id, employee_id, name, department) VALUES ($user_id, '$employee_id', '$name', '$department')";
            $conn->query($sql2);

            $conn->commit();
            $success = 'Registration successful! You can now login.';
        } catch (Exception $e) {
            $conn->rollback();
            $error = 'Registration failed. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lecturer Registration - Smart Student</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card" style="max-width: 500px;">
            <h2>Lecturer Registration</h2>
            <p>Create your account to manage exam results</p>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="employee_id">Employee ID</label>
                        <input type="text" id="employee_id" name="employee_id" class="form-control" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="department">Department</label>
                    <input type="text" id="department" name="department" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control" required>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" class="form-control" required>
                    </div>
                </div>

                <button type="submit" class="btn" style="background: var(--warning);">Register as Lecturer</button>
            </form>

            <div class="auth-links">
                <p>Already have an account? <a href="index.php">Login here</a></p>
                <p style="margin-top: 10px;">Are you a student? <a href="register.php">Register here</a></p>
            </div>
        </div>
    </div>
</body>
</html>
