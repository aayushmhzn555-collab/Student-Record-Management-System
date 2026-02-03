<?php
require_once '../includes/auth.php';
requireAdmin();

require_once '../config/db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    $conn = getDB();
    
    // First, check if the student exists
    $check_query = mysqli_query($conn, "SELECT * FROM students WHERE id = $id");
    
    if (mysqli_num_rows($check_query) > 0) {
        
        mysqli_query($conn, "DELETE FROM grades WHERE student_id = $id");
        
        // Now delete the student
        if (mysqli_query($conn, "DELETE FROM students WHERE id = $id")) {
            $_SESSION['success'] = 'Student deleted successfully!';
        } else {
            $_SESSION['error'] = 'Error deleting student: ' . mysqli_error($conn);
        }
    } else {
        $_SESSION['error'] = 'Student not found!';
    }
    
    mysqli_close($conn);
} else {
    $_SESSION['error'] = 'Invalid student ID!';
}

header("Location: students.php");
exit();
?>