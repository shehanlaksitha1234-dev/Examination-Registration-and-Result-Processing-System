<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'lecturer') {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$lecturer_query = $conn->query("SELECT * FROM lecturers WHERE user_id = $user_id");
$lecturer = $lecturer_query->fetch_assoc();

// Stats
$total_results_entered = $conn->query("SELECT COUNT(*) as count FROM results")->fetch_assoc()['count'];
$total_pending_results = $conn->query("SELECT COUNT(*) as count FROM applications WHERE status = 'approved' AND id NOT IN (SELECT id FROM results)")->fetch_assoc()['count'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lecturer Dashboard - Smart Student</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-wrapper">
        <?php include 'navbar.php'; ?>
        
        <div class="main-content">
            <div class="header">
                <div class="header-title">Welcome, <?php echo $lecturer['name']; ?></div>
                <div class="user-profile">
                    <span><i class="fas fa-user-circle fa-lg"></i> <?php echo $lecturer['employee_id']; ?> (<?php echo $lecturer['department']; ?>)</span>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-card" style="border-top: 4px solid var(--warning);">
                    <div class="stat-title">Total Results Processed</div>
                    <div class="stat-value"><?php echo $total_results_entered; ?></div>
                </div>
                <div class="stat-card" style="border-top: 4px solid var(--danger);">
                    <div class="stat-title">Pending Results to Enter</div>
                    <div class="stat-value"><?php echo $total_pending_results; ?></div>
                </div>
            </div>

            <div class="card">
                <h3 style="margin-bottom: 20px;">Quick Actions</h3>
                <p style="color: var(--text-muted); margin-bottom: 20px;">As a lecturer, you can view approved student applications and enter their marks. You can also publish the results for students to view.</p>
                <a href="results.php" class="btn" style="width: auto; background: var(--warning);"><i class="fas fa-pencil-alt"></i> Start Processing Results</a>
            </div>
        </div>
    </div>
</body>
</html>
