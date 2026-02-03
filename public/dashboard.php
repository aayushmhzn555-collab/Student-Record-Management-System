<?php
require_once '../includes/auth.php';
requireLogin();

require_once '../config/db.php';
require_once '../includes/header.php';

$conn = getDB();

// Get user role
$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
?>

<h1>Dashboard</h1>

<?php if ($role == 'admin'): ?>
    <!-- Admin Dashboard -->
    <h2>Welcome, Admin!</h2>
    
    <?php
  
    $total_students_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM students");
    $total_students_row = mysqli_fetch_assoc($total_students_result);
    $total_students = $total_students_row['total'];
    
    $total_grades_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM grades");
    $total_grades_row = mysqli_fetch_assoc($total_grades_result);
    $total_grades = $total_grades_row['total'];
    
    $recent_students = mysqli_query($conn, "SELECT * FROM students ORDER BY created_at DESC LIMIT 5");
    ?>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin: 30px 0;">
        <div style="background: white; padding: 20px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
            <h3>Total Students</h3>
            <p style="font-size: 36px; font-weight: bold; color: #3498db;"><?php echo $total_students; ?></p>
        </div>
        
        <div style="background: white; padding: 20px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
            <h3>Total Grades Assigned</h3>
            <p style="font-size: 36px; font-weight: bold; color: #2ecc71;"><?php echo $total_grades; ?></p>
        </div>
        
        <div style="background: white; padding: 20px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
            <h3>Quick Actions</h3>
            <a href="students.php" class="btn" style="display: block; margin-bottom: 10px;">Manage Students</a>
            <a href="manage_grades.php" class="btn" style="background: #8e44ad; display: block; margin-bottom: 10px;">Manage Grades</a>
            <a href="add.php" class="btn" style="background: #27ae60; display: block; margin-bottom: 10px;">Add Student</a>
            <a href="search.php" class="btn" style="background: #f39c12; display: block;">Search</a>
        </div>
    </div>
    
    <h3>Recent Students</h3>
    <?php if (mysqli_num_rows($recent_students) > 0): ?>
        <table style="width: 100%; border-collapse: collapse; background: white; margin: 20px 0; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
            <tr>
                <th style="padding: 12px; text-align: left; background: #2c3e50; color: white;">Student ID</th>
                <th style="padding: 12px; text-align: left; background: #2c3e50; color: white;">Name</th>
                <th style="padding: 12px; text-align: left; background: #2c3e50; color: white;">Email</th>
                <th style="padding: 12px; text-align: left; background: #2c3e50; color: white;">Course</th>
                <th style="padding: 12px; text-align: left; background: #2c3e50; color: white;">Year</th>
                <th style="padding: 12px; text-align: left; background: #2c3e50; color: white;">Actions</th>
            </tr>
            <?php while ($student = mysqli_fetch_assoc($recent_students)): ?>
            <tr style="border-bottom: 1px solid #ddd;">
                <td style="padding: 12px; text-align: left;"><?php echo htmlspecialchars($student['student_id']); ?></td>
                <td style="padding: 12px; text-align: left;"><?php echo htmlspecialchars($student['name']); ?></td>
                <td style="padding: 12px; text-align: left;"><?php echo htmlspecialchars($student['email']); ?></td>
                <td style="padding: 12px; text-align: left;"><?php echo htmlspecialchars($student['course']); ?></td>
                <td style="padding: 12px; text-align: left;"><?php echo htmlspecialchars($student['year']); ?></td>
                <td style="padding: 12px; text-align: left;">
                    <a href="edit.php?id=<?php echo $student['id']; ?>" class="btn" style="padding: 5px 10px; font-size: 12px; margin-right: 5px;">Edit</a>
                    <a href="delete.php?id=<?php echo $student['id']; ?>" 
                       class="btn" 
                       style="background: #e74c3c; padding: 5px 10px; font-size: 12px;"
                       onclick="return confirm('Are you sure you want to delete this student?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No students found.</p>
    <?php endif; ?>
    
<?php else: ?>
    <!-- Student Dashboard -->
    <h2>Welcome, <?php echo htmlspecialchars($username); ?>!</h2>
    
    <?php
    // Get student info from users table
    $user_query = mysqli_query($conn, "SELECT username, email FROM users WHERE id = $user_id");
    $user = mysqli_fetch_assoc($user_query);
    
    // Get student details
    $student_query = mysqli_query($conn, "SELECT * FROM students WHERE student_id = '{$user['username']}' OR email = '{$user['email']}'");
    $student = mysqli_fetch_assoc($student_query);
    
    if ($student):
        // Get recent grades
        $recent_grades = mysqli_query($conn, "SELECT * FROM grades WHERE student_id = {$student['id']} ORDER BY academic_year DESC, semester DESC LIMIT 5");
        
        // Get overall statistics
        $stats_query = mysqli_query($conn, "SELECT 
            COUNT(*) as total_subjects, 
            AVG(marks) as avg_marks,
            MAX(marks) as highest_mark,
            MIN(marks) as lowest_mark
            FROM grades WHERE student_id = {$student['id']}");
        $stats = mysqli_fetch_assoc($stats_query);
    ?>
    
    <div style="background: white; padding: 20px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin: 20px 0;">
        <h3>Student Information</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 15px;">
            <div>
                <label style="color: #7f8c8d; font-size: 14px;">Student ID</label>
                <p style="font-size: 18px; font-weight: bold;"><?php echo htmlspecialchars($student['student_id']); ?></p>
            </div>
            <div>
                <label style="color: #7f8c8d; font-size: 14px;">Name</label>
                <p style="font-size: 18px; font-weight: bold;"><?php echo htmlspecialchars($student['name']); ?></p>
            </div>
            <div>
                <label style="color: #7f8c8d; font-size: 14px;">Course & Year</label>
                <p style="font-size: 18px; font-weight: bold;">
                    <?php echo htmlspecialchars($student['course']); ?> - Year <?php echo htmlspecialchars($student['year']); ?>
                </p>
            </div>
            <?php if ($stats['avg_marks']): ?>
            <div>
                <label style="color: #7f8c8d; font-size: 14px;">Average Marks</label>
                <p style="font-size: 18px; font-weight: bold; color: #2ecc71;">
                    <?php echo number_format($stats['avg_marks'], 2); ?>
                </p>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <div style="display: flex; gap: 15px; margin: 20px 0;">
        <a href="profile.php" class="btn">My Profile</a>
        <a href="view_grades.php" class="btn" style="background: #8e44ad;">View Grades</a>
        <?php if ($stats['total_subjects'] > 0): ?>
        <a href="view_grades.php?print=1" class="btn" style="background: #f39c12;">Print Report</a>
        <?php endif; ?>
    </div>
    
    <?php if ($stats['total_subjects'] > 0): ?>
    <h3>Performance Summary</h3>
    <div style="background: white; padding: 20px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin: 20px 0;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px;">
            <div style="text-align: center;">
                <div style="font-size: 14px; color: #7f8c8d;">Total Subjects</div>
                <div style="font-size: 32px; font-weight: bold; color: #3498db;"><?php echo $stats['total_subjects']; ?></div>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 14px; color: #7f8c8d;">Highest Score</div>
                <div style="font-size: 32px; font-weight: bold; color: #27ae60;"><?php echo number_format($stats['highest_mark'], 2); ?></div>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 14px; color: #7f8c8d;">Lowest Score</div>
                <div style="font-size: 32px; font-weight: bold; color: #e74c3c;"><?php echo number_format($stats['lowest_mark'], 2); ?></div>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 14px; color: #7f8c8d;">Overall Grade</div>
                <div style="font-size: 32px; font-weight: bold; color: #8e44ad;">
                    <?php echo getGradeFromMarks($stats['avg_marks']); ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <h3>Recent Grades</h3>
    <?php if (mysqli_num_rows($recent_grades) > 0): ?>
        <table style="width: 100%; border-collapse: collapse; background: white; margin: 20px 0; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
            <tr>
                <th style="padding: 12px; text-align: left; background: #2c3e50; color: white;">Subject</th>
                <th style="padding: 12px; text-align: center; background: #2c3e50; color: white;">Marks</th>
                <th style="padding: 12px; text-align: center; background: #2c3e50; color: white;">Grade</th>
                <th style="padding: 12px; text-align: center; background: #2c3e50; color: white;">Semester</th>
                <th style="padding: 12px; text-align: center; background: #2c3e50; color: white;">Academic Year</th>
            </tr>
            <?php while ($grade = mysqli_fetch_assoc($recent_grades)): ?>
            <tr style="border-bottom: 1px solid #ddd;">
                <td style="padding: 12px; text-align: left; vertical-align: middle;"><?php echo htmlspecialchars($grade['subject']); ?></td>
                <td style="padding: 12px; text-align: center; vertical-align: middle;"><?php echo number_format($grade['marks'], 2); ?></td>
                <td style="padding: 12px; text-align: center; vertical-align: middle;">
                    <span style="display: inline-block; padding: 4px 12px; background: #3498db; color: white; border-radius: 20px; font-weight: 600; text-align: center;">
                        <?php echo htmlspecialchars($grade['grade']); ?>
                    </span>
                </td>
                <td style="padding: 12px; text-align: center; vertical-align: middle;"><?php echo htmlspecialchars($grade['semester']); ?></td>
                <td style="padding: 12px; text-align: center; vertical-align: middle;"><?php echo htmlspecialchars($grade['academic_year']); ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
        <div style="text-align: center; margin-top: 20px;">
            <a href="view_grades.php" class="btn">View All Grades</a>
        </div>
    <?php else: ?>
        <p>No grades recorded yet.</p>
    <?php endif; ?>
    
    <?php else: ?>
    <div style="text-align: center; padding: 40px; background: white; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
        <p style="color: #7f8c8d; margin-bottom: 20px;">Student information not found.</p>
        <a href="profile.php" class="btn">Complete Your Profile</a>
    </div>
    <?php endif; ?>
    
<?php endif; ?>

<?php
function getGradeFromMarks($marks) {
    if ($marks >= 90) return 'A+';
    if ($marks >= 80) return 'A';
    if ($marks >= 70) return 'B+';
    if ($marks >= 60) return 'B';
    if ($marks >= 50) return 'C+';
    if ($marks >= 40) return 'C';
    if ($marks >= 30) return 'D';
    return 'F';
}

mysqli_close($conn);
require_once '../includes/footer.php';
?>