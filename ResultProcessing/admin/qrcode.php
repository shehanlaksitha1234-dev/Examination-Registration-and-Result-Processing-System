<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

// Get the current server protocol and host dynamically
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";

// If using localhost, it's better to use the actual local IP address so phones on the same network can access it.
// We'll fallback to HTTP_HOST if server IP isn't available.
$host = $_SERVER['HTTP_HOST'];
if ($host == 'localhost') {
    $host = getHostByName(getHostName());
}

// Path to the main application
$system_url = $protocol . "://" . $host . "/ResultProcessing/index.php";

// Generate QR Code via an API
$qr_api_url = "https://api.qrserver.com/v1/create-qr-code/?size=350x350&margin=20&data=" . urlencode($system_url);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Access QR Code - Smart Student</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .qr-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 40px;
            background: white; /* Force white background so QR is highly readable */
            border-radius: 16px;
            max-width: 500px;
            margin: 0 auto;
            color: #333;
        }
        
        @media print {
            body { background: white !important; }
            .sidebar { display: none !important; }
            .dashboard-wrapper { display: block; }
            .main-content { padding: 0; }
            .card { border: none; box-shadow: none; }
            .print-btn, .header { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="dashboard-wrapper">
        <?php include 'navbar.php'; ?>
        
        <div class="main-content">
            <div class="header">
                <div class="header-title">System Access QR Code</div>
                <button onclick="window.print()" class="btn print-btn" style="width: auto; background: var(--primary-color);"><i class="fas fa-print"></i> Print Poster</button>
            </div>

            <div class="card" style="display: flex; justify-content: center;">
                <div class="qr-container">
                    <h2 style="margin-bottom: 10px; font-weight: 700;">Exam Application System</h2>
                    <p style="margin-bottom: 25px; color: #555; font-size: 15px;">Scan this QR code using your mobile phone's camera to instantly access the Student and Lecturer Portals.</p>
                    
                    <img src="<?php echo $qr_api_url; ?>" alt="System Access QR Code" style="border: 2px solid #ddd; border-radius: 8px; margin-bottom: 20px;">
                    
                    <p style="font-size: 14px; color: #666; word-break: break-all;">Direct Link: <br><strong><?php echo $system_url; ?></strong></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
