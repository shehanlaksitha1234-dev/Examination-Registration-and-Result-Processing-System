<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

// Get all results and approved applications
$query = "SELECT s.id as student_id, e.id as exam_id, s.name, s.registration_number, e.exam_code, e.exam_name, r.marks, r.grade, r.published 
          FROM results r
          JOIN students s ON r.student_id = s.id
          JOIN exams e ON r.exam_id = e.id
          ORDER BY e.exam_date DESC, s.registration_number ASC";
          
$results_list = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Results - Smart Student</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-wrapper">
        <?php include 'navbar.php'; ?>
        
        <div class="main-content">
            <div class="header">
                <div class="header-title">View Student Results</div>
            </div>

            <div class="card">
                <h3 style="margin-bottom: 20px;">Existing Results</h3>
                <p style="color: var(--text-muted); margin-bottom: 20px;">
                    <i class="fas fa-info-circle"></i> Note: Only Lecturers have the permission to add or modify student results. Admin accounts can only view them.
                </p>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Reg No</th>
                                <th>Exam</th>
                                <th>Marks</th>
                                <th>Grade</th>
                                <th>Published Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($results_list && $results_list->num_rows > 0): ?>
                                <?php while($row = $results_list->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row['name']; ?></td>
                                    <td><?php echo $row['registration_number']; ?></td>
                                    <td><?php echo $row['exam_code']; ?></td>
                                    <td><?php echo $row['marks'] !== null ? $row['marks'] : '-'; ?></td>
                                    <td>
                                        <?php if($row['grade']) echo "<strong>{$row['grade']}</strong>"; else echo "-"; ?>
                                    </td>
                                    <td>
                                        <?php if($row['published'] == 1): ?>
                                            <span class="badge badge-success">Published</span>
                                        <?php else: ?>
                                            <span class="badge badge-pending">Hidden</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="6" style="text-align: center;">No results found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
