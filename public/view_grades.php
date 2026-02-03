<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

// Get current student's info from users table
$user_id = $_SESSION['user_id'];
$conn = getDB();

// Get student ID from users table (username field contains student ID)
$user_query = "SELECT username FROM users WHERE id = ?";
$stmt = mysqli_prepare($conn, $user_query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$user_result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($user_result); 
mysqli_stmt_close($stmt);

// Get student details from students table using username/email
if ($user) {
    $student_query = "SELECT * FROM students WHERE student_id = ? OR email = ?";
    $stmt = mysqli_prepare($conn, $student_query);
    mysqli_stmt_bind_param($stmt, "ss", $user['username'], $_SESSION['email']);
    mysqli_stmt_execute($stmt);
    $student_result = mysqli_stmt_get_result($stmt);
    $student = mysqli_fetch_assoc($student_result); // FIXED: Changed $stmt_result to $student_result
    mysqli_stmt_close($stmt);
}

require_once '../includes/header.php';
?>

<div class="card">
    <h1>My Grades</h1>
    
    <div class="grades-summary">
        <?php if ($student): ?>
            <div class="student-info">
                <h3>Student Information</h3>
                <div class="info-grid">
                    <div class="info-item">
                        <label>Name:</label>
                        <span><?php echo htmlspecialchars($student['name']); ?></span>
                    </div>
                    <div class="info-item">
                        <label>Student ID:</label>
                        <span><?php echo htmlspecialchars($student['student_id']); ?></span>
                    </div>
                    <div class="info-item">
                        <label>Course:</label>
                        <span><?php echo htmlspecialchars($student['course']); ?></span>
                    </div>
                    <div class="info-item">
                        <label>Year:</label>
                        <span><?php echo htmlspecialchars($student['year']); ?></span>
                    </div>
                </div>
            </div>
            
            <?php
            // Get all academic years with grades
            $years_query = "SELECT DISTINCT academic_year FROM grades WHERE student_id = ? ORDER BY academic_year DESC";
            $stmt = mysqli_prepare($conn, $years_query);
            mysqli_stmt_bind_param($stmt, "i", $student['id']);
            mysqli_stmt_execute($stmt);
            $years_result = mysqli_stmt_get_result($stmt);
            
            if (mysqli_num_rows($years_result) > 0) {
                while($year_row = mysqli_fetch_assoc($years_result)) {
                    $academic_year = $year_row['academic_year'];
                    ?>
                    
                    <div class="academic-year-section">
                        <h3>Academic Year: <?php echo htmlspecialchars($academic_year); ?></h3>
                        
                        <?php
                        // Get semesters for this year
                        $semesters_query = "SELECT DISTINCT semester FROM grades WHERE student_id = ? AND academic_year = ? ORDER BY semester";
                        $stmt2 = mysqli_prepare($conn, $semesters_query);
                        mysqli_stmt_bind_param($stmt2, "is", $student['id'], $academic_year);
                        mysqli_stmt_execute($stmt2);
                        $semesters_result = mysqli_stmt_get_result($stmt2);
                        
                        while($semester_row = mysqli_fetch_assoc($semesters_result)) {
                            $semester = $semester_row['semester'];
                            ?>
                            
                            <div class="semester-section">
                                <h4>Semester <?php echo $semester; ?></h4>
                                
                                <?php
                                // Get grades for this semester
                                $grades_query = "SELECT subject, marks, grade FROM grades WHERE student_id = ? AND academic_year = ? AND semester = ? ORDER BY subject";
                                $stmt3 = mysqli_prepare($conn, $grades_query);
                                mysqli_stmt_bind_param($stmt3, "isi", $student['id'], $academic_year, $semester);
                                mysqli_stmt_execute($stmt3);
                                $grades_result = mysqli_stmt_get_result($stmt3);
                                
                                if (mysqli_num_rows($grades_result) > 0) {
                                    $semester_marks = 0;
                                    $semester_subjects = 0;
                                    ?>
                                    
                                    <table class="grades-table">
                                        <thead>
                                            <tr>
                                                <th>Subject</th>
                                                <th>Marks</th>
                                                <th>Grade</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            while($grade = mysqli_fetch_assoc($grades_result)) {
                                                $semester_marks += $grade['marks'];
                                                $semester_subjects++;
                                                ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($grade['subject']); ?></td>
                                                    <td><?php echo number_format($grade['marks'], 2); ?></td>
                                                    <td>
                                                        <span class="grade-badge grade-<?php echo strtolower($grade['grade']); ?>">
                                                            <?php echo htmlspecialchars($grade['grade']); ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <?php if ($grade['marks'] >= 40): ?>
                                                            <span class="status-pass">Pass</span>
                                                        <?php else: ?>
                                                            <span class="status-fail">Fail</span>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                            ?>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="4" style="background: #f8f9fa; font-weight: 500;">
                                                    <div style="display: flex; justify-content: space-between;">
                                                        <span>Semester Average:</span>
                                                        <span>
                                                            <?php 
                                                            $average = $semester_subjects > 0 ? $semester_marks / $semester_subjects : 0;
                                                            echo number_format($average, 2);
                                                            ?>
                                                            (<?php echo getGradeFromMarks($average); ?>)
                                                        </span>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                    <?php
                                } else {
                                    echo '<p class="no-grades">No grades found for this semester.</p>';
                                }
                                mysqli_stmt_close($stmt3);
                                ?>
                            </div>
                            <?php
                        }
                        mysqli_stmt_close($stmt2);
                        ?>
                    </div>
                    <?php
                }
            } else {
                ?>
                <div class="no-grades-message">
                    <p>No grades have been recorded yet.</p>
                    <p>Please contact your course coordinator if you believe this is an error.</p>
                </div>
                <?php
            }
            ?>
        <?php else: ?>
            <div class="alert error">
                <p>Student information not found. Please contact administrator.</p>
            </div>
        <?php endif; ?>
    </div>
    
    <?php if ($student): ?>
    <div class="overall-performance">
        <h3>Overall Performance</h3>
        <?php
        // Calculate overall statistics
        $overall_query = "SELECT COUNT(*) as total_subjects, 
                         AVG(marks) as average_marks, 
                         MIN(marks) as lowest_mark, 
                         MAX(marks) as highest_mark 
                         FROM grades WHERE student_id = ?";
        $stmt = mysqli_prepare($conn, $overall_query);
        mysqli_stmt_bind_param($stmt, "i", $student['id']);
        mysqli_stmt_execute($stmt);
        $overall_result = mysqli_stmt_get_result($stmt);
        $overall = mysqli_fetch_assoc($overall_result);
        mysqli_stmt_close($stmt);
        
        if ($overall['total_subjects'] > 0) {
            ?>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-value"><?php echo $overall['total_subjects']; ?></div>
                    <div class="stat-label">Total Subjects</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value"><?php echo number_format($overall['average_marks'], 2); ?></div>
                    <div class="stat-label">Average Marks</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value grade-<?php echo strtolower(getGradeFromMarks($overall['average_marks'])); ?>">
                        <?php echo getGradeFromMarks($overall['average_marks']); ?>
                    </div>
                    <div class="stat-label">Overall Grade</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value"><?php echo number_format($overall['highest_mark'], 2); ?></div>
                    <div class="stat-label">Highest Score</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value"><?php echo number_format($overall['lowest_mark'], 2); ?></div>
                    <div class="stat-label">Lowest Score</div>
                </div>
            </div>
            <?php
        } else {
            echo '<p>No grades recorded yet.</p>';
        }
        ?>
    </div>
    <?php endif; ?>
</div>

<?php
mysqli_close($conn);
?>

<style>
    .grades-summary {
        margin: 30px 0;
    }
    
    .student-info {
        background: white;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 30px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    
    .student-info h3 {
        color: #2c3e50;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #f1f1f1;
    }
    
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 15px;
    }
    
    .info-item {
        display: flex;
        flex-direction: column;
    }
    
    .info-item label {
        font-weight: 500;
        color: #7f8c8d;
        font-size: 14px;
        margin-bottom: 5px;
    }
    
    .info-item span {
        font-size: 16px;
        color: #2c3e50;
    }
    
    .academic-year-section {
        background: white;
        padding: 25px;
        border-radius: 8px;
        margin-bottom: 25px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    
    .academic-year-section h3 {
        color: #2c3e50;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #f1f1f1;
    }
    
    .semester-section {
        margin-bottom: 25px;
        padding: 20px;
        background: #f8f9fa;
        border-radius: 6px;
    }
    
    .semester-section h4 {
        color: #34495e;
        margin-bottom: 15px;
        font-size: 18px;
    }
    
    .grades-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 6px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    
    .grades-table th {
        background: #2c3e50;
        color: white;
        padding: 12px;
        text-align: left;
        font-weight: 500;
    }
    
    .grades-table td {
        padding: 12px;
        border-bottom: 1px solid #eee;
    }
    
    .grades-table tr:hover {
        background: #f9f9f9;
    }
    
    .grade-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 14px;
        min-width: 40px;
        text-align: center;
    }
    
    .grade-a+ { background: #27ae60; color: white; }
    .grade-a { background: #2ecc71; color: white; }
    .grade-b+ { background: #3498db; color: white; }
    .grade-b { background: #2980b9; color: white; }
    .grade-c+ { background: #f39c12; color: white; }
    .grade-c { background: #d35400; color: white; }
    .grade-d { background: #e74c3c; color: white; }
    .grade-f { background: #c0392b; color: white; }
    
    .status-pass {
        color: #27ae60;
        font-weight: 500;
    }
    
    .status-fail {
        color: #e74c3c;
        font-weight: 500;
    }
    
    .no-grades {
        text-align: center;
        padding: 20px;
        color: #7f8c8d;
        font-style: italic;
    }
    
    .no-grades-message {
        text-align: center;
        padding: 40px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    
    .no-grades-message p {
        margin-bottom: 10px;
        color: #7f8c8d;
    }
    
    .overall-performance {
        background: white;
        padding: 25px;
        border-radius: 8px;
        margin-top: 30px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    
    .overall-performance h3 {
        color: #2c3e50;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #f1f1f1;
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 20px;
    }
    
    .stat-card {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        text-align: center;
        transition: transform 0.2s;
    }
    
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .stat-value {
        font-size: 32px;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 8px;
    }
    
    .stat-label {
        color: #7f8c8d;
        font-size: 14px;
        font-weight: 500;
    }
    
    @media (max-width: 768px) {
        .info-grid {
            grid-template-columns: 1fr;
        }
        
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .grades-table {
            font-size: 14px;
        }
        
        .grades-table th,
        .grades-table td {
            padding: 8px;
        }
    }
    
    @media (max-width: 480px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .semester-section {
            padding: 15px;
        }
    }
</style>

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

require_once '../includes/footer.php';