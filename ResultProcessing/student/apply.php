<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$student_id = $conn->query("SELECT id FROM students WHERE user_id = $user_id")->fetch_assoc()['id'];

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['apply_exam'])) {
    $exam_id = (int)$_POST['exam_id'];
    
    $exam_type = $conn->real_escape_string($_POST['exam_type']);
    $fee = 0.00;
    if ($exam_type == 'resit') $fee = 300.00;
    elseif ($exam_type == 'medical') $fee = 200.00;
    
    // Check if already applied
    $check = $conn->query("SELECT id FROM applications WHERE student_id = $student_id AND exam_id = $exam_id");
    if ($check->num_rows > 0) {
        $error = "You have already applied for this exam.";
    } else {
        $conn->query("INSERT INTO applications (student_id, exam_id, exam_type, fee) VALUES ($student_id, $exam_id, '$exam_type', $fee)");
        $success = "Successfully applied for the exam. Please check application status for updates.";
    }
}

// Get available exams not yet applied
$available_exams = $conn->query("
    SELECT e.* FROM exams e 
    WHERE e.id NOT IN (SELECT exam_id FROM applications WHERE student_id = $student_id)
    ORDER BY e.exam_date ASC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply for Exams - Smart Student</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-wrapper">
        <?php include 'navbar.php'; ?>
        
        <div class="main-content">
            <div class="header">
                <div class="header-title">Apply for Exams</div>
            </div>

            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="card">
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Exam Code</th>
                                <th>Exam Name</th>
                                <th>Format</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($available_exams->num_rows > 0): ?>
                                <?php while($row = $available_exams->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row['exam_code']; ?></td>
                                    <td><?php echo $row['exam_name']; ?></td>
                                    <td><span class="badge" style="background: <?php echo $row['exam_format'] == 'Practical' ? 'var(--warning)' : 'var(--primary-color)'; ?>;"><?php echo $row['exam_format'] ?? 'Theory'; ?></span></td>
                                    <td><?php echo $row['exam_date']; ?></td>
                                    <td>
                                        <form method="POST" style="display:flex; gap: 10px; align-items: center;">
                                            <input type="hidden" name="apply_exam" value="1">
                                            <input type="hidden" name="exam_id" value="<?php echo $row['id']; ?>">
                                            <select name="exam_type" class="form-control" style="width: auto; padding: 4px;" required>
                                                <option value="proper">Proper (Free)</option>
                                                <option value="resit">Resit (Rs 300)</option>
                                                <option value="medical">Medical (Rs 200)</option>
                                            </select>
                                            <button type="submit" class="btn btn-sm" style="background: var(--primary-color);">Apply</button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="5" style="text-align: center;">No new exams available for application.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
