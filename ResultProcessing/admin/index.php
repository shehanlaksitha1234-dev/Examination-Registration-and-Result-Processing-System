<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

// Fetch stats
$total_students = $conn->query("SELECT COUNT(*) as count FROM students")->fetch_assoc()['count'];
$total_exams = $conn->query("SELECT COUNT(*) as count FROM exams")->fetch_assoc()['count'];
$pending_apps = $conn->query("SELECT COUNT(*) as count FROM applications WHERE status = 'pending'")->fetch_assoc()['count'];
$published_results = $conn->query("SELECT COUNT(*) as count FROM results WHERE published = 1")->fetch_assoc()['count'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Smart Student</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-wrapper">
        <?php include 'navbar.php'; ?>
        
        <div class="main-content">
            <div class="header">
                <div class="header-title">Admin Dashboard</div>
                <div class="user-profile">
                    <span><i class="fas fa-user-circle fa-lg"></i> Administrator</span>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-title">Total Students</div>
                    <div class="stat-value"><?php echo $total_students; ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-title">Total Exams</div>
                    <div class="stat-value"><?php echo $total_exams; ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-title">Pending Applications</div>
                    <div class="stat-value" style="color: var(--warning);"><?php echo $pending_apps; ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-title">Published Results</div>
                    <div class="stat-value" style="color: var(--success);"><?php echo $published_results; ?></div>
                </div>
            </div>

            <div class="card">
                <h3 style="margin-bottom: 20px;">Recent Applications</h3>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Reg No</th>
                                <th>Exam</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $apps_query = "SELECT a.*, s.name, s.registration_number, e.exam_code 
                                           FROM applications a 
                                           JOIN students s ON a.student_id = s.id 
                                           JOIN exams e ON a.exam_id = e.id 
                                           ORDER BY a.applied_at DESC LIMIT 5";
                            $apps = $conn->query($apps_query);
                            
                            if ($apps->num_rows > 0) {
                                while($row = $apps->fetch_assoc()) {
                                    $badge_class = 'badge-' . $row['status'];
                                    echo "<tr>
                                        <td>{$row['name']}</td>
                                        <td>{$row['registration_number']}</td>
                                        <td>{$row['exam_code']}</td>
                                        <td><span class='badge {$badge_class}'>".ucfirst($row['status'])."</span></td>
                                        <td>".date('M d, Y', strtotime($row['applied_at']))."</td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='5' style='text-align: center; color: var(--text-muted);'>No recent applications found.</td></tr>";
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
