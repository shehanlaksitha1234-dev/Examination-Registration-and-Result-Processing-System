<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_exam'])) {
        $exam_code = $conn->real_escape_string($_POST['exam_code']);
        $exam_name = $conn->real_escape_string($_POST['exam_name']);
        $exam_format = $conn->real_escape_string($_POST['exam_format']);
        $exam_date = $conn->real_escape_string($_POST['exam_date']);
        
        $sql = "INSERT INTO exams (exam_code, exam_name, exam_format, exam_date) VALUES ('$exam_code', '$exam_name', '$exam_format', '$exam_date')";
        if ($conn->query($sql)) {
            $success = "Exam added successfully.";
        } else {
            $error = "Failed to add exam. Code might already exist.";
        }
    } elseif (isset($_POST['delete_exam'])) {
        $exam_id = (int)$_POST['exam_id'];
        $conn->query("DELETE FROM exams WHERE id = $exam_id");
        $success = "Exam deleted.";
    }
}

$exams = $conn->query("SELECT * FROM exams ORDER BY exam_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Exams - Smart Student</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-wrapper">
        <?php include 'navbar.php'; ?>
        
        <div class="main-content">
            <div class="header">
                <div class="header-title">Manage Exams</div>
            </div>

            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="card" style="margin-bottom: 30px;">
                <h3 style="margin-bottom: 20px;">Add New Exam</h3>
                <form method="POST" action="">
                    <input type="hidden" name="add_exam" value="1">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div class="form-group">
                            <label>Exam Code</label>
                            <input type="text" name="exam_code" class="form-control" required placeholder="e.g. CS101">
                        </div>
                        <div class="form-group">
                            <label>Exam Name</label>
                            <input type="text" name="exam_name" class="form-control" required placeholder="Introduction to CS">
                        </div>
                        <div class="form-group">
                            <label>Exam Format</label>
                            <select name="exam_format" class="form-control" required>
                                <option value="Theory">Theory</option>
                                <option value="Practical">Practical</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Exam Date</label>
                            <input type="date" name="exam_date" class="form-control" required>
                        </div>
                    </div>
                    <button type="submit" class="btn" style="width: auto;">Add Exam</button>
                </form>
            </div>

            <div class="card">
                <h3 style="margin-bottom: 20px;">Existing Exams</h3>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Name</th>
                                <th>Format</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $exams->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['exam_code']; ?></td>
                                <td><?php echo $row['exam_name']; ?></td>
                                <td><span class="badge" style="background: <?php echo $row['exam_format'] == 'Practical' ? 'var(--warning)' : 'var(--primary-color)'; ?>;"><?php echo $row['exam_format'] ?? 'Theory'; ?></span></td>
                                <td><?php echo $row['exam_date']; ?></td>
                                <td>
                                    <form method="POST" action="" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this exam? All related applications and results will be lost.');">
                                        <input type="hidden" name="delete_exam" value="1">
                                        <input type="hidden" name="exam_id" value="<?php echo $row['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
