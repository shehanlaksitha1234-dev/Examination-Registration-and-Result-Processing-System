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

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['pay_fee'])) {
    $app_id = (int)$_POST['app_id'];
    // In a real scenario, this would redirect to a payment gateway
    // Here we simulate successful payment
    $conn->query("UPDATE applications SET payment_status = 'paid' WHERE id = $app_id AND student_id = $student_id");
    $success = "Payment successful!";
}

$apps_query = "SELECT a.*, e.exam_code, e.exam_name, e.fee 
               FROM applications a 
               JOIN exams e ON a.exam_id = e.id 
               WHERE a.student_id = $student_id 
               ORDER BY a.applied_at DESC";
$apps = $conn->query($apps_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Status - Smart Student</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-wrapper">
        <?php include 'navbar.php'; ?>
        
        <div class="main-content">
            <div class="header">
                <div class="header-title">Application Status & Payment</div>
            </div>

            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <div class="card">
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Exam Code</th>
                                <th>Exam Name</th>
                                <th>Type</th>
                                <th>Fee</th>
                                <th>Status</th>
                                <th>Payment</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($apps->num_rows > 0): ?>
                                <?php while($row = $apps->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row['exam_code']; ?></td>
                                    <td><?php echo $row['exam_name']; ?></td>
                                    <td><?php echo ucfirst($row['exam_type'] ?? 'Proper'); ?></td>
                                    <td>Rs <?php echo number_format($row['fee'] ?? 0, 2); ?></td>
                                    <td><span class="badge badge-<?php echo $row['status']; ?>"><?php echo ucfirst($row['status']); ?></span></td>
                                    <td><span class="badge badge-<?php echo $row['payment_status']; ?>"><?php echo ucfirst($row['payment_status']); ?></span></td>
                                    <td>
                                        <?php if ($row['payment_status'] == 'unpaid'): ?>
                                            <?php if ($row['fee'] > 0): ?>
                                                <button type="button" class="btn btn-sm" style="background: #3b82f6;" onclick="openPaymentModal(<?php echo $row['id']; ?>, '<?php echo number_format($row['fee'] ?? 0, 2); ?>')"><i class="fas fa-credit-card"></i> Pay Now</button>
                                            <?php else: ?>
                                                <form method="POST">
                                                    <input type="hidden" name="pay_fee" value="1">
                                                    <input type="hidden" name="app_id" value="<?php echo $row['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-success"><i class="fas fa-check"></i> Complete Free Application</button>
                                                </form>
                                            <?php endif; ?>
                                        <?php elseif ($row['payment_status'] == 'paid'): ?>
                                            <button class="btn btn-sm" style="background: var(--success); cursor: default;" disabled><i class="fas fa-check"></i> Paid</button>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="6" style="text-align: center;">No applications found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Modal -->
    <div id="paymentModal" class="modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
        <div class="modal-content" style="background: white; padding: 30px; border-radius: 8px; width: 400px; max-width: 90%; box-shadow: 0 4px 20px rgba(0,0,0,0.2);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3 style="margin: 0; color: #333;"><i class="fas fa-lock" style="color: #22c55e;"></i> Secure Checkout</h3>
                <i class="fas fa-times" style="cursor: pointer; color: #888;" onclick="document.getElementById('paymentModal').style.display='none'"></i>
            </div>
            
            <div style="background: #f8f9fa; padding: 15px; border-radius: 6px; margin-bottom: 20px; text-align: center; border: 1px solid #e9ecef;">
                <p style="margin: 0; color: var(--text-muted); font-size: 14px;">Total Amount to Pay</p>
                <strong id="payAmount" style="font-size: 24px; color: #111;"></strong>
            </div>
            
            <form method="POST" id="paymentForm">
                <input type="hidden" name="pay_fee" value="1">
                <input type="hidden" name="app_id" id="payAppId" value="">
                
                <div class="form-group">
                    <label style="color: #444; font-size: 14px;">Cardholder Name</label>
                    <input type="text" class="form-control" required placeholder="e.g. John Doe" style="border: 1px solid #ccc; color: #333;">
                </div>
                <div class="form-group">
                    <label style="color: #444; font-size: 14px;">Card Number</label>
                    <div style="position: relative;">
                        <input type="text" class="form-control" required placeholder="0000 0000 0000 0000" style="border: 1px solid #ccc; color: #333; padding-left: 35px;" pattern="\d{16}">
                        <i class="fab fa-cc-visa" style="position: absolute; left: 10px; top: 12px; color: #1434CB; font-size: 18px;"></i>
                    </div>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label style="color: #444; font-size: 14px;">Expiry Date</label>
                        <input type="text" class="form-control" required placeholder="MM/YY" style="border: 1px solid #ccc; color: #333;" pattern="\d{2}/\d{2}">
                    </div>
                    <div class="form-group">
                        <label style="color: #444; font-size: 14px;">CVV</label>
                        <input type="text" class="form-control" required placeholder="123" style="border: 1px solid #ccc; color: #333;" pattern="\d{3,4}">
                    </div>
                </div>
                <div style="display: flex; gap: 10px; margin-top: 20px;">
                    <button type="submit" class="btn" style="flex: 1; background: #3b82f6; width: 100%;">Pay Securely</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    function openPaymentModal(appId, amount) {
        document.getElementById('payAppId').value = appId;
        document.getElementById('payAmount').innerText = 'Rs ' + amount;
        document.getElementById('paymentModal').style.display = 'flex';
    }
    </script>
</body>
</html>
