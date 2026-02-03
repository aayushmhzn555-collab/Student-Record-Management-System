<?php
ob_start();

require_once '../includes/auth.php';
requireAdmin();

require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/header.php';

if (!function_exists('validateDate')) {
    function validateDate($date, $format = 'Y-m-d') {
        $d = DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) == $date;
    }
}

$conn = getDB();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = sanitize($_POST['student_id']);
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $course = sanitize($_POST['course']);
    $year = (int)$_POST['year'];
    $enrollment_date = sanitize($_POST['enrollment_date']);
    
    // Validate input
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = 'Invalid email format';
    } elseif (!validateDate($enrollment_date)) {
        $_SESSION['error'] = 'Invalid date format';
    } else {
        // Check if student ID already exists in students table
        $check_stmt = mysqli_prepare($conn, "SELECT id FROM students WHERE student_id = ?");
        mysqli_stmt_bind_param($check_stmt, "s", $student_id);
        mysqli_stmt_execute($check_stmt);
        mysqli_stmt_store_result($check_stmt);
        
        if (mysqli_stmt_num_rows($check_stmt) > 0) {
            $_SESSION['error'] = 'Student ID already exists';
            mysqli_stmt_close($check_stmt);
        } else {
            mysqli_stmt_close($check_stmt);
            
            // Check if email already exists in students table
            $check_email_stmt = mysqli_prepare($conn, "SELECT id FROM students WHERE email = ?");
            mysqli_stmt_bind_param($check_email_stmt, "s", $email);
            mysqli_stmt_execute($check_email_stmt);
            mysqli_stmt_store_result($check_email_stmt);
            
            if (mysqli_stmt_num_rows($check_email_stmt) > 0) {
                $_SESSION['error'] = 'Email already exists in students records';
                mysqli_stmt_close($check_email_stmt);
            } else {
                mysqli_stmt_close($check_email_stmt);
                
                // Check if email already exists in users table
                $check_user_email_stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
                mysqli_stmt_bind_param($check_user_email_stmt, "s", $email);
                mysqli_stmt_execute($check_user_email_stmt);
                mysqli_stmt_store_result($check_user_email_stmt);
                
                if (mysqli_stmt_num_rows($check_user_email_stmt) > 0) {
                    $_SESSION['error'] = 'Email already exists in user accounts';
                    mysqli_stmt_close($check_user_email_stmt);
                } else {
                    mysqli_stmt_close($check_user_email_stmt);
                    
                    // Check if username already exists in users table
                    $check_user_stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ?");
                    mysqli_stmt_bind_param($check_user_stmt, "s", $student_id);
                    mysqli_stmt_execute($check_user_stmt);
                    mysqli_stmt_store_result($check_user_stmt);
                    
                    if (mysqli_stmt_num_rows($check_user_stmt) > 0) {
                        $_SESSION['error'] = 'Username already exists in user accounts';
                        mysqli_stmt_close($check_user_stmt);
                    } else {
                        mysqli_stmt_close($check_user_stmt);
                        
                        try {
                            mysqli_begin_transaction($conn);
                            
                            $default_password = 'student123';
                            $hashed_password = password_hash($default_password, PASSWORD_DEFAULT);
                            
                            $user_stmt = mysqli_prepare($conn, 
                                "INSERT INTO users (username, email, password, role) 
                                 VALUES (?, ?, ?, 'student')"
                            );
                            mysqli_stmt_bind_param($user_stmt, "sss", $student_id, $email, $hashed_password);
                            
                            if (!mysqli_stmt_execute($user_stmt)) {
                                throw new Exception('User account creation failed: ' . mysqli_error($conn));
                            }
                            mysqli_stmt_close($user_stmt);
                            
                            $stmt = mysqli_prepare($conn, 
                                "INSERT INTO students (student_id, name, email, phone, course, year, enrollment_date) 
                                 VALUES (?, ?, ?, ?, ?, ?, ?)"
                            );
                            mysqli_stmt_bind_param($stmt, "sssssis", 
                                $student_id, $name, $email, $phone, $course, $year, $enrollment_date
                            );
                            
                            if (!mysqli_stmt_execute($stmt)) {
                                throw new Exception('Error adding student record: ' . mysqli_error($conn));
                            }
                            mysqli_stmt_close($stmt);
                            
                            mysqli_commit($conn);
                            
                            $_SESSION['success'] = 
                                'Student added successfully!<br><br>' .
                                '<strong>Login Details:</strong><br>' .
                                '<strong>Student ID:</strong> ' . htmlspecialchars($student_id) . '<br>' .
                                '<strong>Password:</strong> student123<br><br>';
                            
                            // Clean output buffer and redirect
                            ob_end_clean();
                            header("Location: students.php");
                            exit();
                            
                        } catch (Exception $e) {
                            mysqli_rollback($conn);
                            $_SESSION['error'] = $e->getMessage();
                        }
                    }
                }
            }
        }
    }
}
?>

<div class="card">
    <h1>Add New Student</h1>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert error">
            <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert success">
            <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="" style="max-width: 600px;" onsubmit="return validateForm()">
        <div class="form-group">
            <label>Student ID *</label>
            <input type="text" name="student_id" 
                   value="<?php echo isset($_POST['student_id']) ? htmlspecialchars($_POST['student_id']) : ''; ?>" 
                   required pattern="[A-Za-z0-9\-_]+" 
                   title="Only letters, numbers, hyphens, and underscores allowed">
            <small style="color: #7f8c8d;">This will be used as username for login</small>
        </div>
        
        <div class="form-group">
            <label>Full Name *</label>
            <input type="text" name="name" 
                   value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" 
                   required>
        </div>
        
        <div class="form-group">
            <label>Email *</label>
            <input type="email" name="email" 
                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                   required>
            <small style="color: #7f8c8d;">Will be used for login and communication</small>
        </div>
        
        <div class="form-group">
            <label>Phone</label>
            <input type="tel" name="phone" 
                   value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>"
                   pattern="[\d\s\-\+\(\)]+"
                   title="Enter valid phone number">
        </div>
        
        <div class="form-group">
            <label>Course *</label>
            <select name="course" required>
                <option value="">Select Course</option>
                <option value="Computer Science" <?php echo isset($_POST['course']) && $_POST['course'] == 'Computer Science' ? 'selected' : ''; ?>>Computer Science</option>
                <option value="Mathematics" <?php echo isset($_POST['course']) && $_POST['course'] == 'Mathematics' ? 'selected' : ''; ?>>Mathematics</option>
                <option value="Physics" <?php echo isset($_POST['course']) && $_POST['course'] == 'Physics' ? 'selected' : ''; ?>>Physics</option>
                <option value="Chemistry" <?php echo isset($_POST['course']) && $_POST['course'] == 'Chemistry' ? 'selected' : ''; ?>>Chemistry</option>
                <option value="Biology" <?php echo isset($_POST['course']) && $_POST['course'] == 'Biology' ? 'selected' : ''; ?>>Biology</option>
                <option value="Engineering" <?php echo isset($_POST['course']) && $_POST['course'] == 'Engineering' ? 'selected' : ''; ?>>Engineering</option>
                <option value="Business" <?php echo isset($_POST['course']) && $_POST['course'] == 'Business' ? 'selected' : ''; ?>>Business</option>
                <option value="Arts" <?php echo isset($_POST['course']) && $_POST['course'] == 'Arts' ? 'selected' : ''; ?>>Arts</option>
            </select>
        </div>
        
        <div class="form-group">
            <label>Year *</label>
            <select name="year" required>
                <option value="">Select Year</option>
                <option value="1" <?php echo isset($_POST['year']) && $_POST['year'] == '1' ? 'selected' : ''; ?>>1st Year</option>
                <option value="2" <?php echo isset($_POST['year']) && $_POST['year'] == '2' ? 'selected' : ''; ?>>2nd Year</option>
                <option value="3" <?php echo isset($_POST['year']) && $_POST['year'] == '3' ? 'selected' : ''; ?>>3rd Year</option>
                <option value="4" <?php echo isset($_POST['year']) && $_POST['year'] == '4' ? 'selected' : ''; ?>>4th Year</option>
            </select>
        </div>
        
        <div class="form-group">
            <label>Enrollment Date *</label>
            <input type="date" name="enrollment_date" 
                   value="<?php echo isset($_POST['enrollment_date']) ? htmlspecialchars($_POST['enrollment_date']) : date('Y-m-d'); ?>" 
                   required max="<?php echo date('Y-m-d'); ?>">
        </div>
        
        <button type="submit" class="btn">Add Student</button>
        <a href="students.php" class="btn" style="background: #95a5a6;">Cancel</a>
    </form>
</div>

<script>
function validateForm() {
    const enrollmentDate = document.querySelector('input[name="enrollment_date"]').value;
    const today = new Date().toISOString().split('T')[0];
    
    // Validate enrollment date is not in the future
    if (enrollmentDate > today) {
        alert('Enrollment date cannot be in the future');
        return false;
    }
    
    return true;
}
</script>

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
        margin-right: 10px;
    }
    
    .btn:hover {
        background: #2980b9;
    }
    
    .alert {
        padding: 10px;
        margin: 10px 0;
        border-radius: 4px;
    }
    
    .alert.error {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    
    .alert.success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
</style>

<?php
mysqli_close($conn);
require_once '../includes/footer.php';
ob_end_flush();
?>