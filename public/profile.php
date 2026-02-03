<?php
require_once '../includes/auth.php';
requireLogin(); 

// Only students can view their profile
if ($_SESSION['role'] != 'student') {
    header("Location: dashboard.php");
    exit();
}

require_once '../config/db.php';

$conn = getDB();

$email = $_SESSION['email'];
$result = mysqli_query($conn, "SELECT * FROM students WHERE email = '$email'");
$student = mysqli_fetch_assoc($result);

require_once '../includes/header.php';
?>

<div class="card">
    <h1>My Profile</h1>

    <?php if ($student): ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
            <div style="background: #f8f9fa; padding: 20px; border-radius: 5px;">
                <h3>Basic Information</h3>
                <p><strong>Student ID:</strong><br>
                <?php echo htmlspecialchars($student['student_id']); ?></p>
                <p><strong>Name:</strong><br>
                <?php echo htmlspecialchars($student['name']); ?></p>
                <p><strong>Email:</strong><br>
                <?php echo htmlspecialchars($student['email']); ?></p>
                <p><strong>Phone:</strong><br>
                <?php echo htmlspecialchars($student['phone']); ?></p>
            </div>
            
            <div style="background: #f8f9fa; padding: 20px; border-radius: 5px;">
                <h3>Academic Information</h3>
                <p><strong>Course:</strong><br>
                <?php echo htmlspecialchars($student['course']); ?></p>
                <p><strong>Year:</strong><br>
                <?php echo htmlspecialchars($student['year']); ?></p>
                <p><strong>Grade:</strong><br>
                <?php echo htmlspecialchars($student['grade']); ?></p>
                <p><strong>Enrollment Date:</strong><br>
                <?php echo htmlspecialchars($student['enrollment_date']); ?></p>
            </div>
        </div>
        
        <div style="margin-top: 30px; padding: 20px; background: #e8f4fd; border-radius: 5px;">
            <h3>Account Information</h3>
            <p><strong>Username:</strong> <?php echo htmlspecialchars($_SESSION['username']); ?></p>
            <p><strong>Role:</strong> <?php echo htmlspecialchars($_SESSION['role']); ?></p>
            <p><strong>Logged in as:</strong> Student</p>
        </div>
    <?php else: ?>
        <div style="padding: 30px; text-align: center; background: #f8d7da; border-radius: 5px;">
            <h3>No Profile Found</h3>
            <p>Your student profile information was not found in the system.</p>
            <p>Please contact the administrator to add your student record.</p>
        </div>
    <?php endif; ?>
</div>

<?php
mysqli_close($conn);
require_once '../includes/footer.php';
?>