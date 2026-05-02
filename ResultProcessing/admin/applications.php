<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $app_id = (int)$_POST['app_id'];
    $action = $_POST['action'];
    
    if ($action == 'approve') {
        $conn->query("UPDATE applications SET status = 'approved' WHERE id = $app_id");
        $success = "Application approved.";
    } elseif ($action == 'reject') {
        $conn->query("UPDATE applications SET status = 'rejected' WHERE id = $app_id");
        $success = "Application rejected.";
    } elseif ($action == 'payment') {
        $conn->query("UPDATE applications SET payment_status = 'paid' WHERE id = $app_id");
        $success = "Payment status updated to Paid.";
    }
}

$query = "SELECT a.*, s.name, s.registration_number, e.exam_code, e.exam_name 
          FROM applications a 
          JOIN students s ON a.student_id = s.id 
          JOIN exams e ON a.exam_id = e.id 
          ORDER BY a.applied_at DESC";
$apps = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Applications - Smart Student</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-wrapper">
        <?php include 'navbar.php'; ?>
        
        <div class="main-content">
            <div class="header">
                <div class="header-title">Exam Applications</div>
            </div>

            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <div class="card">
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Reg No</th>
                                <th>Exam</th>
                                <th>Type</th>
                                <th>Fee</th>
                                <th>Status</th>
                                <th>Payment</th>
                                <th>Date Applied</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $apps->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['name']; ?></td>
                                <td><?php echo $row['registration_number']; ?></td>
                                <td><?php echo $row['exam_code']; ?></td>
                                <td><span class="badge" style="background: var(--text-muted);"><?php echo ucfirst($row['exam_type'] ?? 'Proper'); ?></span></td>
                                <td>Rs <?php echo number_format($row['fee'] ?? 0, 2); ?></td>
                                <td><span class="badge badge-<?php echo $row['status']; ?>"><?php echo ucfirst($row['status']); ?></span></td>
                                <td><span class="badge badge-<?php echo $row['payment_status']; ?>"><?php echo ucfirst($row['payment_status']); ?></span></td>
                                <td><?php echo date('M d, Y', strtotime($row['applied_at'])); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <?php if ($row['status'] == 'pending'): ?>
                                            <form method="POST" style="display:inline;">
                                                <input type="hidden" name="app_id" value="<?php echo $row['id']; ?>">
                                                <input type="hidden" name="action" value="approve">
                                                <button type="submit" class="btn btn-sm btn-success" title="Approve"><i class="fas fa-check"></i></button>
                                            </form>
                                            <form method="POST" style="display:inline;">
                                                <input type="hidden" name="app_id" value="<?php echo $row['id']; ?>">
                                                <input type="hidden" name="action" value="reject">
                                                <button type="submit" class="btn btn-sm btn-danger" title="Reject"><i class="fas fa-times"></i></button>
                                            </form>
                                        <?php endif; ?>
                                        <?php if ($row['payment_status'] == 'unpaid' && $row['status'] == 'approved'): ?>
                                            <form method="POST" style="display:inline;">
                                                <input type="hidden" name="app_id" value="<?php echo $row['id']; ?>">
                                                <input type="hidden" name="action" value="payment">
                                                <button type="submit" class="btn btn-sm" style="background:#3b82f6;" title="Mark Paid"><i class="fas fa-dollar-sign"></i></button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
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
