<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

$success = '';
$error = '';
$student_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$student_id) {
    header("Location: students.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $reg_no = $conn->real_escape_string($_POST['registration_number']);
    $program = $conn->real_escape_string($_POST['program']);
    $email = $conn->real_escape_string($_POST['email']);
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];
    $user_id = (int)$_POST['user_id'];

    $check = $conn->query("SELECT id FROM users WHERE username = '$username' AND id != $user_id");
    if ($check->num_rows > 0) {
        $error = "Username is already taken by another account.";
    } else {
        $conn->begin_transaction();
        try {
            $conn->query("UPDATE students SET name = '$name', registration_number = '$reg_no', program = '$program' WHERE id = $student_id");
            
            if (!empty($password)) {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $conn->query("UPDATE users SET email = '$email', username = '$username', password = '$hashed_password' WHERE id = $user_id");
            } else {
                $conn->query("UPDATE users SET email = '$email', username = '$username' WHERE id = $user_id");
            }
            
            $conn->commit();
            $success = "Student updated successfully.";
            // Refresh student data after update
            $student['username'] = $username;
            $student['email'] = $email;
            $student['name'] = $name;
            $student['registration_number'] = $reg_no;
            $student['program'] = $program;
        } catch (Exception $e) {
            $conn->rollback();
            $error = "Failed to update student.";
        }
    }
}

$query = "SELECT s.*, u.email, u.username FROM students s JOIN users u ON s.user_id = u.id WHERE s.id = $student_id";
$result = $conn->query($query);

if ($result->num_rows == 0) {
    header("Location: students.php");
    exit();
}

$student = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student - Smart Student</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-wrapper">
        <?php include 'navbar.php'; ?>
        
        <div class="main-content">
            <div class="header">
                <div class="header-title">Edit Student</div>
                <a href="students.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to Students</a>
            </div>

            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="card" style="max-width: 600px; margin: 0 auto;">
                <form method="POST" action="">
                    <input type="hidden" name="user_id" value="<?php echo $student['user_id']; ?>">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="name" class="form-control" value="<?php echo $student['name']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Registration Number</label>
                        <input type="text" name="registration_number" class="form-control" value="<?php echo $student['registration_number']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Program</label>
                        <input type="text" name="program" class="form-control" value="<?php echo $student['program']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" class="form-control" value="<?php echo $student['email']; ?>" required>
                    </div>
                    <div style="border-top: 1px solid var(--border-color); margin: 20px 0; padding-top: 20px;">
                        <h4 style="margin-bottom: 15px;">Account Credentials</h4>
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" value="<?php echo $student['username']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label>New Password (leave blank to keep current password)</label>
                            <input type="password" name="password" class="form-control" placeholder="Enter new password">
                        </div>
                    </div>
                    <button type="submit" class="btn">Update Student</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
