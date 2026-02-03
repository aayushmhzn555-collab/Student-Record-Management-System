<?php
require_once '../includes/auth.php';
requireAdmin(); 

require_once '../config/db.php';
require_once '../includes/functions.php';

$conn = getDB();
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Get student data
$result = mysqli_query($conn, "SELECT * FROM students WHERE id = $id");
$student = mysqli_fetch_assoc($result);

if (!$student) {
    $_SESSION['error'] = 'Student not found';
    header("Location: students.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = sanitize($_POST['student_id']);
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $course = sanitize($_POST['course']);
    $year = sanitize($_POST['year']);
   
    $enrollment_date = sanitize($_POST['enrollment_date']);
    
   
    $check = mysqli_query($conn, "SELECT id FROM students WHERE student_id = '$student_id' AND id != $id");
    if (mysqli_num_rows($check) > 0) {
        $_SESSION['error'] = 'Student ID already exists';
    } else {
        // Prepare statement
        $stmt = mysqli_prepare($conn, "UPDATE students SET student_id = ?, name = ?, email = ?, phone = ?, course = ?, year = ?, grade = ?, enrollment_date = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "ssssssssi", $student_id, $name, $email, $phone, $course, $year, $grade, $enrollment_date, $id);
        
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success'] = 'Student updated successfully!';
            header("Location: students.php");
            exit();
        } else {
            $_SESSION['error'] = 'Error updating student: ' . mysqli_error($conn);
        }
        
        mysqli_stmt_close($stmt);
    }
}

require_once '../includes/header.php';
?>

<div class="card">
    <h1>Edit Student</h1>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert error">
            <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="" style="max-width: 600px; margin-top: 20px;">
        <div class="form-group">
            <label>Student ID *</label>
            <input type="text" name="student_id" value="<?php echo escape($student['student_id']); ?>" required>
        </div>
        
        <div class="form-group">
            <label>Full Name *</label>
            <input type="text" name="name" value="<?php echo escape($student['name']); ?>" required>
        </div>
        
        <div class="form-group">
            <label>Email *</label>
            <input type="email" name="email" value="<?php echo escape($student['email']); ?>" required>
        </div>
        
        <div class="form-group">
            <label>Phone</label>
            <input type="tel" name="phone" value="<?php echo escape($student['phone']); ?>">
        </div>
        
        <div class="form-group">
            <label>Course *</label>
            <select name="course" required>
                <option value="">Select Course</option>
                <option value="Computer Science" <?php echo $student['course'] == 'Computer Science' ? 'selected' : ''; ?>>Computer Science</option>
                <option value="Mathematics" <?php echo $student['course'] == 'Mathematics' ? 'selected' : ''; ?>>Mathematics</option>
                <option value="Physics" <?php echo $student['course'] == 'Physics' ? 'selected' : ''; ?>>Physics</option>
                <option value="Chemistry" <?php echo $student['course'] == 'Chemistry' ? 'selected' : ''; ?>>Chemistry</option>
                <option value="Biology" <?php echo $student['course'] == 'Biology' ? 'selected' : ''; ?>>Biology</option>
                <option value="Engineering" <?php echo $student['course'] == 'Engineering' ? 'selected' : ''; ?>>Engineering</option>
                <option value="Business" <?php echo $student['course'] == 'Business' ? 'selected' : ''; ?>>Business</option>
                <option value="Arts" <?php echo $student['course'] == 'Arts' ? 'selected' : ''; ?>>Arts</option>
            </select>
        </div>
        
        <div class="form-group">
            <label>Year *</label>
            <select name="year" required>
                <option value="">Select Year</option>
                <option value="1" <?php echo $student['year'] == 1 ? 'selected' : ''; ?>>1st Year</option>
                <option value="2" <?php echo $student['year'] == 2 ? 'selected' : ''; ?>>2nd Year</option>
                <option value="3" <?php echo $student['year'] == 3 ? 'selected' : ''; ?>>3rd Year</option>
                <option value="4" <?php echo $student['year'] == 4 ? 'selected' : ''; ?>>4th Year</option>
            </select>
        </div>
        
        
        
        <div class="form-group">
            <label>Enrollment Date *</label>
            <input type="date" name="enrollment_date" value="<?php echo $student['enrollment_date']; ?>" required>
        </div>
        
        <button type="submit" class="btn">Update Student</button>
        <a href="students.php" class="btn" style="background: #95a5a6;">Cancel</a>
    </form>
</div>

<style>
    .card {
        background: white;
        padding: 30px;
        border-radius: 5px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    
    .form-group {
        margin-bottom: 15px;
    }
    
    label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
    }
    
    input, select {
        width: 100%;
        padding: 8px;
        border: 1px solid #ddd;
        border-radius: 4px;
    }
    
    .btn {
        display: inline-block;
        padding: 8px 16px;
        background: #3498db;
        color: white;
        text-decoration: none;
        border-radius: 4px;
        border: none;
        cursor: pointer;
    }
    
    .btn:hover {
        background: #2980b9;
    }
</style>

<?php
mysqli_close($conn);
require_once '../includes/footer.php';
?>