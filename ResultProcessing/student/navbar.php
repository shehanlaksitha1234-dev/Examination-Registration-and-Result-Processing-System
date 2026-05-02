<?php
$current_page = basename($_SERVER['PHP_SELF']);
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];
if ($host == 'localhost') {
    $host = getHostByName(getHostName());
}
$system_url = $protocol . "://" . $host . "/ResultProcessing/index.php";
$qr_api_url = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&margin=10&data=" . urlencode($system_url);
?>
<div class="sidebar">
    <div class="sidebar-logo">
        <i class="fas fa-user-graduate" style="color: var(--primary-color);"></i>
        Smart Student
    </div>
    <ul class="sidebar-menu">
        <li>
            <a href="index.php" class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>">
                <i class="fas fa-home"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="apply.php" class="<?php echo $current_page == 'apply.php' ? 'active' : ''; ?>">
                <i class="fas fa-pen-alt"></i> Apply for Exams
            </a>
        </li>
        <li>
            <a href="status.php" class="<?php echo $current_page == 'status.php' ? 'active' : ''; ?>">
                <i class="fas fa-file-invoice"></i> Application Status
            </a>
        </li>
        <li>
            <a href="results.php" class="<?php echo $current_page == 'results.php' ? 'active' : ''; ?>">
                <i class="fas fa-award"></i> My Results
            </a>
        </li>
    </ul>
    
    <div style="margin-top: auto; padding: 20px; text-align: center;">
        <p style="color: var(--text-muted); font-size: 12px; margin-bottom: 10px;">Scan to access system</p>
        <img src="<?php echo $qr_api_url; ?>" alt="QR Code" style="background: white; border-radius: 8px; width: 120px; height: 120px; margin-bottom: 15px; border: 2px solid var(--border-color);">
        <a href="../logout.php" class="btn btn-secondary" style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px;">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</div>
