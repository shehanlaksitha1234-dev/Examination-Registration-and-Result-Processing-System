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

// Stats
$total_applied = $conn->query("SELECT COUNT(*) as count FROM applications WHERE student_id = $student_id")->fetch_assoc()['count'];
$results_published = $conn->query("SELECT COUNT(*) as count FROM results WHERE student_id = $student_id AND published = 1")->fetch_assoc()['count'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Smart Student</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-wrapper">
        <?php include 'navbar.php'; ?>
        
        <div class="main-content">
            <div class="header">
                <div class="header-title">Welcome, <?php echo $student['name']; ?></div>
                <div class="user-profile">
                    <span><i class="fas fa-user-circle fa-lg"></i> <?php echo $student['registration_number']; ?></span>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-title">Exams Applied</div>
                    <div class="stat-value"><?php echo $total_applied; ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-title">Results Available</div>
                    <div class="stat-value" style="color: var(--success);"><?php echo $results_published; ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-title">Program</div>
                    <div class="stat-value" style="font-size: 18px; line-height: 1.5;"><?php echo $student['program']; ?></div>
                </div>
            </div>

            <div class="card">
                <h3 style="margin-bottom: 20px;">Recent Applications</h3>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Exam Code</th>
                                <th>Exam Name</th>
                                <th>Status</th>
                                <th>Payment</th>
                                <th>Date Applied</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $apps_query = "SELECT a.*, e.exam_code, e.exam_name 
                                           FROM applications a 
                                           JOIN exams e ON a.exam_id = e.id 
                                           WHERE a.student_id = $student_id 
                                           ORDER BY a.applied_at DESC LIMIT 5";
                            $apps = $conn->query($apps_query);
                            
                            if ($apps->num_rows > 0) {
                                while($row = $apps->fetch_assoc()) {
                                    $badge_class = 'badge-' . $row['status'];
                                    $pay_badge = 'badge-' . $row['payment_status'];
                                    echo "<tr>
                                        <td>{$row['exam_code']}</td>
                                        <td>{$row['exam_name']}</td>
                                        <td><span class='badge {$badge_class}'>".ucfirst($row['status'])."</span></td>
                                        <td><span class='badge {$pay_badge}'>".ucfirst($row['payment_status'])."</span></td>
                                        <td>".date('M d, Y', strtotime($row['applied_at']))."</td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='5' style='text-align: center; color: var(--text-muted);'>No applications found.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
