<?php
require_once 'includes/db.php';

echo "Updating database...\n";

// Alter users table to include 'lecturer' role
$sql1 = "ALTER TABLE users MODIFY COLUMN role ENUM('student', 'admin', 'lecturer') NOT NULL";
if ($conn->query($sql1) === TRUE) {
    echo "Users table updated successfully.\n";
} else {
    echo "Error updating users table: " . $conn->error . "\n";
}

// Create lecturers table
$sql2 = "CREATE TABLE IF NOT EXISTS lecturers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    employee_id VARCHAR(20) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    department VARCHAR(100) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)";
if ($conn->query($sql2) === TRUE) {
    echo "Lecturers table created successfully.\n";
} else {
    echo "Error creating lecturers table: " . $conn->error . "\n";
}

// Add exam_type and fee to applications table
try {
    $sql3 = "ALTER TABLE applications ADD COLUMN exam_type ENUM('proper', 'resit', 'medical') DEFAULT 'proper'";
    $conn->query($sql3);
} catch (Exception $e) { }

try {
    $sql4 = "ALTER TABLE applications ADD COLUMN fee DECIMAL(10, 2) DEFAULT 0.00";
    $conn->query($sql4);
} catch (Exception $e) { }

try {
    $sql5 = "ALTER TABLE exams ADD COLUMN exam_format ENUM('Theory', 'Practical') DEFAULT 'Theory'";
    $conn->query($sql5);
} catch (Exception $e) { }

echo "Database update complete.\n";
?>
