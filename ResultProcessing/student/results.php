<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$student_query = $conn->query("SELECT * FROM students WHERE user_id = $user_id");
$student = $student_query->fetch_assoc();
$student_id = $student['id'];

// Get published results
$results_query = "SELECT r.*, e.exam_code, e.exam_name, e.exam_date 
                  FROM results r 
                  JOIN exams e ON r.exam_id = e.id 
                  WHERE r.student_id = $student_id AND r.published = 1 
                  ORDER BY e.exam_date DESC";
$results = $conn->query($results_query);

// Calculate overall GPA (simplified 4.0 scale based on marks)
$total_points = 0;
$total_exams = 0;
$results_data = [];

if ($results->num_rows > 0) {
    while ($row = $results->fetch_assoc()) {
        $results_data[] = $row;
        $total_exams++;
        if ($row['grade'] == 'A+') $total_points += 4.0;
        elseif ($row['grade'] == 'A') $total_points += 4.0;
        elseif ($row['grade'] == 'B') $total_points += 3.0;
        elseif ($row['grade'] == 'C') $total_points += 2.0;
        elseif ($row['grade'] == 'S') $total_points += 1.0;
        else $total_points += 0.0;
    }
}

$gpa = $total_exams > 0 ? number_format($total_points / $total_exams, 2) : "N/A";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Results - Smart Student</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @media print {
            .sidebar, .print-btn { display: none !important; }
            .dashboard-wrapper { display: block; }
            .main-content { padding: 0; }
            body { background: white; color: black; }
            .card { border: none; box-shadow: none; background: white; color: black; }
            table, th, td { border: 1px solid #ccc; color: black; }
            .header-title, .user-profile span, .stat-value, .stat-title { color: black; }
            .stat-card { background: #f8f9fa; border: 1px solid #ddd; }
        }
    </style>
</head>
<body>
    <div class="dashboard-wrapper">
        <?php include 'navbar.php'; ?>
        
        <div class="main-content">
            <div class="header">
                <div class="header-title">My Exam Results</div>
                <button onclick="window.print()" class="btn print-btn" style="width: auto; background: var(--success);"><i class="fas fa-print"></i> Print Report</button>
            </div>

            <div class="card" style="margin-bottom: 30px;">
                <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border-color); padding-bottom: 20px; margin-bottom: 20px;">
                    <div>
                        <h2 style="margin-bottom: 5px;"><?php echo $student['name']; ?></h2>
                        <p style="color: var(--text-muted);">Registration: <?php echo $student['registration_number']; ?> | Program: <?php echo $student['program']; ?></p>
                    </div>
                    <div class="stat-card" style="padding: 15px 30px; text-align: center; border: 2px solid var(--primary-color);">
                        <div class="stat-title">Overall GPA</div>
                        <div class="stat-value" style="color: var(--primary-color); font-size: 36px;"><?php echo $gpa; ?></div>
                    </div>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Exam Code</th>
                                <th>Exam Name</th>
                                <th>Date</th>
                                <th>Marks</th>
                                <th>Grade</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($results_data) > 0): ?>
                                <?php foreach($results_data as $row): ?>
                                <tr>
                                    <td><?php echo $row['exam_code']; ?></td>
                                    <td><?php echo $row['exam_name']; ?></td>
                                    <td><?php echo $row['exam_date']; ?></td>
                                    <td><?php echo $row['marks']; ?></td>
                                    <td><strong><?php echo $row['grade']; ?></strong></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="5" style="text-align: center;">No results published yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
