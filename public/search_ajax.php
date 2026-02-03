<?php
session_start();
require_once '../includes/auth.php';
requireAdmin();
require_once '../config/db.php';

$conn = getDB();

// Get search parameters
$student_id = isset($_POST['student_id']) ? mysqli_real_escape_string($conn, trim($_POST['student_id'])) : '';
$name = isset($_POST['name']) ? mysqli_real_escape_string($conn, trim($_POST['name'])) : '';
$course = isset($_POST['course']) ? mysqli_real_escape_string($conn, trim($_POST['course'])) : '';
$year = isset($_POST['year']) ? intval($_POST['year']) : 0;
$is_ajax = isset($_POST['ajax']) ? true : false;

// Build SQL query
$sql = "SELECT * FROM students WHERE 1=1";

if (!empty($student_id)) {
    $sql .= " AND student_id LIKE '%$student_id%'";
}

if (!empty($name)) {
    $sql .= " AND name LIKE '%$name%'";
}

if (!empty($course)) {
    $sql .= " AND course LIKE '%$course%'";
}

if (!empty($year) && $year > 0) {
    $sql .= " AND year = $year";
}

$sql .= " ORDER BY name";
$result = mysqli_query($conn, $sql);

if (!$result) {
    echo '<div class="alert error">Database error: ' . mysqli_error($conn) . '</div>';
    exit();
}

$count = mysqli_num_rows($result);

if ($count > 0) {
    echo '<h3>Search Results (' . $count . ' students found)</h3>';
    echo '<div style="overflow-x: auto;">';
    echo '<table style="width: 100%; border-collapse: collapse; background: white; margin: 20px 0; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">';
    echo '<tr>';
    echo '<th style="padding: 12px; text-align: center; background: #2c3e50; color: white;">Student ID</th>';
    echo '<th style="padding: 12px; text-align: center; background: #2c3e50; color: white;">Name</th>';
    echo '<th style="padding: 12px; text-align: center; background: #2c3e50; color: white;">Email</th>';
    echo '<th style="padding: 12px; text-align: center; background: #2c3e50; color: white;">Course</th>';
    echo '<th style="padding: 12px; text-align: center; background: #2c3e50; color: white;">Year</th>';
    echo '<th style="padding: 12px; text-align: center; background: #2c3e50; color: white;">Phone</th>';
    echo '</tr>';
    
    while ($student = mysqli_fetch_assoc($result)) {
        echo '<tr style="border-bottom: 1px solid #ddd;">';
        echo '<td style="padding: 12px; text-align: center; vertical-align: middle;">' . htmlspecialchars($student['student_id']) . '</td>';
        echo '<td style="padding: 12px; text-align: center; vertical-align: middle;">' . htmlspecialchars($student['name']) . '</td>';
        echo '<td style="padding: 12px; text-align: center; vertical-align: middle;">' . htmlspecialchars($student['email']) . '</td>';
        echo '<td style="padding: 12px; text-align: center; vertical-align: middle;">' . htmlspecialchars($student['course']) . '</td>';
        echo '<td style="padding: 12px; text-align: center; vertical-align: middle;">' . htmlspecialchars($student['year']) . '</td>';
        echo '<td style="padding: 12px; text-align: center; vertical-align: middle;">' . htmlspecialchars($student['phone']) . '</td>';
        echo '</tr>';
    }
    
    echo '</table>';
    echo '</div>';
} else {
    echo '<div style="text-align: center; padding: 40px; color: #7f8c8d;">';
    echo '<div style="font-size: 48px; margin-bottom: 20px;">🔍</div>';
    echo '<h3>No Students Found</h3>';
    echo '<p>No students match your search criteria.</p>';
    echo '<p>Try different search terms or clear the search to see all students.</p>';
    echo '</div>';
}

mysqli_close($conn);
?>