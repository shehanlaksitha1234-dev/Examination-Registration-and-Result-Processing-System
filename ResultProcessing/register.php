<?php
session_start();
require_once 'includes/db.php';

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin/index.php");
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
    $reg_num = $conn->real_escape_string($_POST['registration_number']);
    $program = $conn->real_escape_string($_POST['program']);

    $check_sql = "SELECT id FROM users WHERE username = '$username' OR email = '$email'";
    $check_res = $conn->query($check_sql);
    
    $check_reg = "SELECT id FROM students WHERE registration_number = '$reg_num'";
    $check_reg_res = $conn->query($check_reg);

    if ($check_res->num_rows > 0) {
        $error = 'Username or email already exists.';
    } elseif ($check_reg_res->num_rows > 0) {
        $error = 'Registration number already exists.';
    } else {
        $conn->begin_transaction();
        try {
            $sql1 = "INSERT INTO users (username, password, role, email) VALUES ('$username', '$password', 'student', '$email')";
            $conn->query($sql1);
            $user_id = $conn->insert_id;

            $sql2 = "INSERT INTO students (user_id, registration_number, name, program) VALUES ($user_id, '$reg_num', '$name', '$program')";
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
    <title>Student Registration - Smart Student</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card" style="max-width: 500px;">
            <h2>Student Registration</h2>
            <p>Create your account to apply for exams</p>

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
                        <label for="registration_number">Registration Number</label>
                        <input type="text" id="registration_number" name="registration_number" class="form-control" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="program">Program / Course</label>
                    <input type="text" id="program" name="program" class="form-control" required>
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

                <button type="submit" class="btn">Create Account</button>
            </form>

            <div class="auth-links">
                <p>Already have an account? <a href="index.php">Login here</a></p>
            </div>
        </div>
    </div>
</body>
</html>
