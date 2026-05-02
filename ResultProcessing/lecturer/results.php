<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'lecturer') {
    header("Location: ../index.php");
    exit();
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_result'])) {
    $student_id = (int)$_POST['student_id'];
    $exam_id = (int)$_POST['exam_id'];
    $marks = (int)$_POST['marks'];
    
    // Calculate grade
    $grade = 'F';
    if ($marks >= 85) $grade = 'A+';
    elseif ($marks >= 75) $grade = 'A';
    elseif ($marks >= 65) $grade = 'B';
    elseif ($marks >= 55) $grade = 'C';
    elseif ($marks >= 35) $grade = 'S';
    
    $published = isset($_POST['published']) ? 1 : 0;

    // Check if result exists
    $check = $conn->query("SELECT id FROM results WHERE student_id = $student_id AND exam_id = $exam_id");
    
    if ($check->num_rows > 0) {
        $conn->query("UPDATE results SET marks = $marks, grade = '$grade', published = $published WHERE student_id = $student_id AND exam_id = $exam_id");
    } else {
        $conn->query("INSERT INTO results (student_id, exam_id, marks, grade, published) VALUES ($student_id, $exam_id, $marks, '$grade', $published)");
    }
    $success = "Result saved successfully.";
}

// Get all students and exams for the manual entry form
$students = $conn->query("SELECT id, name, registration_number FROM students ORDER BY name ASC");
$exams = $conn->query("SELECT id, exam_code, exam_name FROM exams ORDER BY exam_date DESC");

// Get all results and approved applications
$query = "SELECT s.id as student_id, e.id as exam_id, s.name, s.registration_number, e.exam_code, e.exam_name, r.marks, r.grade, r.published 
          FROM results r
          JOIN students s ON r.student_id = s.id
          JOIN exams e ON r.exam_id = e.id
          UNION
          SELECT a.student_id, a.exam_id, s.name, s.registration_number, e.exam_code, e.exam_name, r.marks, r.grade, r.published 
          FROM applications a 
          JOIN students s ON a.student_id = s.id 
          JOIN exams e ON a.exam_id = e.id 
          LEFT JOIN results r ON a.student_id = r.student_id AND a.exam_id = r.exam_id
          WHERE a.status = 'approved' AND r.id IS NULL";
          
$results_list = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Process Results - Smart Student</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        select.form-control { background-color: rgba(15, 23, 42, 0.8); color: white; }
        select.form-control option { background-color: #0f172a; color: white; }
    </style>
</head>
<body>
    <div class="dashboard-wrapper">
        <?php include 'navbar.php'; ?>
        
        <div class="main-content">
            <div class="header">
                <div class="header-title">Process Student Results</div>
            </div>

            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="card" style="margin-bottom: 30px;">
                <h3 style="margin-bottom: 20px;">Manually Add / Edit Result</h3>
                <p style="color: var(--text-muted); margin-bottom: 20px;">Use this form if a student is not appearing in the approved applications list below.</p>
                
                <form method="POST" action="">
                    <input type="hidden" name="save_result" value="1">
                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr auto auto; gap: 15px; align-items: end;">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label>Select Student</label>
                            <select name="student_id" class="form-control" required>
                                <option value="">-- Select Student --</option>
                                <?php while($st = $students->fetch_assoc()): ?>
                                    <option value="<?php echo $st['id']; ?>"><?php echo $st['registration_number'] . ' - ' . $st['name']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label>Select Exam</label>
                            <select name="exam_id" class="form-control" required>
                                <option value="">-- Select Exam --</option>
                                <?php while($ex = $exams->fetch_assoc()): ?>
                                    <option value="<?php echo $ex['id']; ?>"><?php echo $ex['exam_code'] . ' - ' . $ex['exam_name']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label>Marks (0-100)</label>
                            <input type="number" name="marks" min="0" max="100" class="form-control" required>
                        </div>
                        <div class="form-group" style="margin-bottom: 0; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                            <label style="margin-bottom: 12px;">Publish?</label>
                            <input type="checkbox" name="published" value="1" style="transform: scale(1.5);">
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <button type="submit" class="btn" style="background: var(--warning);">Save Result</button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="card">
                <h3 style="margin-bottom: 20px;">Existing Results & Approved Applications</h3>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Reg No</th>
                                <th>Exam</th>
                                <th>Marks</th>
                                <th>Grade</th>
                                <th>Publish</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($results_list && $results_list->num_rows > 0): ?>
                                <?php while($row = $results_list->fetch_assoc()): ?>
                                <tr>
                                    <form method="POST">
                                        <input type="hidden" name="save_result" value="1">
                                        <input type="hidden" name="student_id" value="<?php echo $row['student_id']; ?>">
                                        <input type="hidden" name="exam_id" value="<?php echo $row['exam_id']; ?>">
                                        
                                        <td><?php echo $row['name']; ?></td>
                                        <td><?php echo $row['registration_number']; ?></td>
                                        <td><?php echo $row['exam_code']; ?></td>
                                        <td>
                                            <input type="number" name="marks" min="0" max="100" class="form-control" style="width: 80px; padding: 6px;" value="<?php echo $row['marks'] !== null ? $row['marks'] : ''; ?>" required>
                                        </td>
                                        <td>
                                            <?php if($row['grade']) echo "<strong>{$row['grade']}</strong>"; else echo "-"; ?>
                                        </td>
                                        <td>
                                            <input type="checkbox" name="published" value="1" <?php echo ($row['published'] == 1) ? 'checked' : ''; ?>>
                                        </td>
                                        <td>
                                            <button type="submit" class="btn btn-sm btn-success">Update</button>
                                        </td>
                                    </form>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="7" style="text-align: center;">No results or approved applications found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
