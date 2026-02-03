<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

// Check if user is admin for admin actions
if (isset($_POST['action']) && in_array($_POST['action'], ['search_students', 'get_grade', 'save_grade', 'delete_grade'])) {
    requireAdmin();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    $conn = getDB();
    
    switch($action) {
        case 'search_students':
            searchStudents($conn);
            break;
            
        case 'get_grade':
            getGrade($conn);
            break;
            
        case 'save_grade':
            saveGrade($conn);
            break;
            
        case 'delete_grade':
            deleteGrade($conn);
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
    
    mysqli_close($conn);
}

function searchStudents($conn) {
    $student_id = $_POST['student_id'] ?? '';
    $name = $_POST['name'] ?? '';
    $course = $_POST['course'] ?? '';
    $year = $_POST['year'] ?? '';
    
    $query = "SELECT s.id, s.student_id, s.name, s.email, s.course, s.year 
              FROM students s 
              WHERE 1=1";
    
    if (!empty($student_id)) {
        $query .= " AND s.student_id LIKE '%" . mysqli_real_escape_string($conn, $student_id) . "%'";
    }
    
    if (!empty($name)) {
        $query .= " AND s.name LIKE '%" . mysqli_real_escape_string($conn, $name) . "%'";
    }
    
    if (!empty($course)) {
        $query .= " AND s.course LIKE '%" . mysqli_real_escape_string($conn, $course) . "%'";
    }
    
    if (!empty($year)) {
        $query .= " AND s.year = " . intval($year);
    }
    
    $query .= " ORDER BY s.name LIMIT 50";
    
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) > 0) {
        echo '<table>';
        echo '<tr>';
        echo '<th>Student ID</th>';
        echo '<th>Name</th>';
        echo '<th>Course</th>';
        echo '<th>Year</th>';
        echo '<th>Email</th>';
        echo '<th>Actions</th>';
        echo '</tr>';
        
        while($student = mysqli_fetch_assoc($result)) {
            echo '<tr>';
            echo '<td>' . htmlspecialchars($student['student_id']) . '</td>';
            echo '<td>' . htmlspecialchars($student['name']) . '</td>';
            echo '<td>' . htmlspecialchars($student['course']) . '</td>';
            echo '<td>' . htmlspecialchars($student['year']) . '</td>';
            echo '<td>' . htmlspecialchars($student['email']) . '</td>';
            echo '<td>';
            echo '<a href="manage_grades.php?student_id=' . $student['id'] . '" class="btn" style="padding: 5px 10px; font-size: 12px;">Manage Grades</a>';
            echo '</td>';
            echo '</tr>';
        }
        
        echo '</table>';
    } else {
        echo '<div style="text-align: center; padding: 30px; color: #7f8c8d;">';
        echo '<p>No students found matching your criteria.</p>';
        echo '</div>';
    }
}

function getGrade($conn) {
    $grade_id = $_POST['grade_id'] ?? 0;
    
    $query = "SELECT * FROM grades WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $grade_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if ($grade = mysqli_fetch_assoc($result)) {
        echo json_encode([
            'success' => true,
            'grade' => $grade
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Grade not found'
        ]);
    }
    
    mysqli_stmt_close($stmt);
}

function saveGrade($conn) {
    $grade_id = $_POST['grade_id'] ?? 0;
    $student_id = $_POST['student_id'] ?? 0;
    $subject = $_POST['subject'] ?? '';
    $marks = $_POST['marks'] ?? 0;
    $grade = $_POST['grade'] ?? '';
    $semester = $_POST['semester'] ?? '';
    $academic_year = $_POST['academic_year'] ?? date('Y');
    
    // Validate marks
    $marks = floatval($marks);
    if ($marks < 0 || $marks > 100) {
        echo json_encode([
            'success' => false,
            'message' => 'Marks must be between 0 and 100'
        ]);
        return;
    }
    
    if ($grade_id > 0) {
        // Update existing grade
        $query = "UPDATE grades SET subject = ?, marks = ?, grade = ?, semester = ?, academic_year = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "sdsssi", $subject, $marks, $grade, $semester, $academic_year, $grade_id);
    } else {
        // Insert new grade
        $query = "INSERT INTO grades (student_id, subject, marks, grade, semester, academic_year) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "isdsss", $student_id, $subject, $marks, $grade, $semester, $academic_year);
    }
    
    if (mysqli_stmt_execute($stmt)) {
        echo json_encode([
            'success' => true,
            'message' => $grade_id > 0 ? 'Grade updated successfully!' : 'Grade added successfully!'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Error: ' . mysqli_error($conn)
        ]);
    }
    
    mysqli_stmt_close($stmt);
}

function deleteGrade($conn) {
    $grade_id = $_POST['grade_id'] ?? 0;
    
    $query = "DELETE FROM grades WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $grade_id);
    
    if (mysqli_stmt_execute($stmt)) {
        echo json_encode([
            'success' => true,
            'message' => 'Grade deleted successfully!'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Error: ' . mysqli_error($conn)
        ]);
    }
    
    mysqli_stmt_close($stmt);
}
?>