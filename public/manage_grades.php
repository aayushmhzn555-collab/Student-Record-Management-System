<?php
require_once '../includes/auth.php';
requireAdmin();
require_once '../includes/header.php';

// Check if student_id is provided
$student_id = isset($_GET['student_id']) ? intval($_GET['student_id']) : 0;

// Get student info if student_id is provided
$student = null;
if ($student_id > 0) {
    require_once '../config/db.php';
    $conn = getDB();
    $stmt = mysqli_prepare($conn, "SELECT * FROM students WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $student_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $student = mysqli_fetch_assoc($result);
    mysqli_close($conn);
}
?>

<!-- Add flex container for the entire page -->
<div style="display: flex; flex-direction: column; min-height: 100vh;">
    <div style="flex: 1;">
        <div class="container">
            <div class="card">
                <h1><?php echo $student ? "Manage Grades - " . htmlspecialchars($student['name']) : "Manage Student Grades"; ?></h1>
                
                <?php if (!$student): ?>
                <!-- Search Section with Live Search (enabled by default) -->
                <div class="search-section">
                    <h3>Select Student</h3>
                    
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 25px; margin: 25px 0;">
                        <div class="form-group">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50; font-size: 14px;">Student ID</label>
                            <input type="text" id="search_student_id" placeholder="e.g., S001" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                        </div>
                        
                        <div class="form-group">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50; font-size: 14px;">Name</label>
                            <input type="text" id="search_name" placeholder="e.g., John" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                        </div>
                        
                        <div class="form-group">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50; font-size: 14px;">Course</label>
                            <input type="text" id="search_course" placeholder="e.g., Computer Science" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                        </div>
                        
                        <div class="form-group">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50; font-size: 14px;">Year</label>
                            <select id="search_year" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                                <option value="">All Years</option>
                                <option value="1">1st Year</option>
                                <option value="2">2nd Year</option>
                                <option value="3">3rd Year</option>
                                <option value="4">4th Year</option>
                            </select>
                        </div>
                    </div>
                    
                    <div style="margin-top: 25px;">
                        <button onclick="searchStudents()" class="btn" style="padding: 10px 20px;">Search Students</button>
                    </div>
                    
                    <!-- Hidden checkbox for live search - checked by default -->
                    <input type="checkbox" id="live_search" checked style="display: none;">
                </div>

                <div id="studentsList">
                    <div style="text-align: center; padding: 40px; color: #7f8c8d;">
                        <p>Start typing to search for students</p>
                    </div>
                </div>
                <?php else: ?>
                <!-- Grade Management for Specific Student -->
                <div style="margin-bottom: 30px;">
                    <div style="background: white; padding: 20px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 20px;">
                        <h3>Student Information</h3>
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 15px;">
                            <div>
                                <label style="color: #7f8c8d; font-size: 14px;">Student ID</label>
                                <p style="font-size: 16px; font-weight: bold;"><?php echo htmlspecialchars($student['student_id']); ?></p>
                            </div>
                            <div>
                                <label style="color: #7f8c8d; font-size: 14px;">Name</label>
                                <p style="font-size: 16px; font-weight: bold;"><?php echo htmlspecialchars($student['name']); ?></p>
                            </div>
                            <div>
                                <label style="color: #7f8c8d; font-size: 14px;">Course & Year</label>
                                <p style="font-size: 16px; font-weight: bold;">
                                    <?php echo htmlspecialchars($student['course']); ?> - Year <?php echo htmlspecialchars($student['year']); ?>
                                </p>
                            </div>
                        </div>
                        <div style="margin-top: 15px;">
                            <a href="manage_grades.php" class="btn" style="background: #95a5a6;">Back to Student List</a>
                        </div>
                    </div>
                    
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                        <h3>Student Grades</h3>
                        <button onclick="showAddGradeForm()" class="btn" style="background: #27ae60;">+ Add New Grade</button>
                    </div>
                    
                    <div id="gradesList">
                        <?php
                        require_once '../config/db.php';
                        $conn = getDB();
                        
                        // Get all grades for this student
                        $grades_query = "SELECT * FROM grades WHERE student_id = ? ORDER BY academic_year DESC, semester, subject";
                        $stmt = mysqli_prepare($conn, $grades_query);
                        mysqli_stmt_bind_param($stmt, "i", $student_id);
                        mysqli_stmt_execute($stmt);
                        $grades_result = mysqli_stmt_get_result($stmt);
                        
                        if (mysqli_num_rows($grades_result) > 0):
                            $total_marks = 0;
                            $total_subjects = 0;
                        ?>
                        <table>
                            <tr>
                                <th>Subject</th>
                                <th>Marks</th>
                                <th>Grade</th>
                                <th>Semester</th>
                                <th>Academic Year</th>
                                <th>Actions</th>
                            </tr>
                            <?php while($grade = mysqli_fetch_assoc($grades_result)): 
                                $total_marks += $grade['marks'];
                                $total_subjects++;
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($grade['subject']); ?></td>
                                <td><?php echo number_format($grade['marks'], 2); ?></td>
                                <td>
                                    <span style="display: inline-block; padding: 4px 12px; background: #3498db; color: white; border-radius: 20px; font-weight: 600;">
                                        <?php echo htmlspecialchars($grade['grade']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($grade['semester']); ?></td>
                                <td><?php echo htmlspecialchars($grade['academic_year']); ?></td>
                                <td>
                                    <button onclick="editGrade(<?php echo $grade['id']; ?>)" class="btn" style="padding: 5px 10px; font-size: 12px; margin-right: 5px;">Edit</button>
                                    <button onclick="deleteGrade(<?php echo $grade['id']; ?>)" class="btn" style="background: #e74c3c; padding: 5px 10px; font-size: 12px;">Delete</button>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </table>
                        
                        <?php if ($total_subjects > 0): 
                            $average = $total_marks / $total_subjects;
                        ?>
                        <div style="margin-top: 20px; padding: 15px; background: white; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                            <h4>Performance Summary</h4>
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; margin-top: 10px;">
                                <div style="text-align: center;">
                                    <div style="font-size: 14px; color: #7f8c8d;">Total Subjects</div>
                                    <div style="font-size: 24px; font-weight: bold; color: #3498db;"><?php echo $total_subjects; ?></div>
                                </div>
                                <div style="text-align: center;">
                                    <div style="font-size: 14px; color: #7f8c8d;">Total Marks</div>
                                    <div style="font-size: 24px; font-weight: bold; color: #2ecc71;"><?php echo number_format($total_marks, 2); ?></div>
                                </div>
                                <div style="text-align: center;">
                                    <div style="font-size: 14px; color: #7f8c8d;">Average</div>
                                    <div style="font-size: 24px; font-weight: bold; color: #8e44ad;"><?php echo number_format($average, 2); ?></div>
                                </div>
                                <div style="text-align: center;">
                                    <div style="font-size: 14px; color: #7f8c8d;">Overall Grade</div>
                                    <div style="font-size: 24px; font-weight: bold; color: #f39c12;">
                                        <?php echo getGradeFromMarks($average); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php else: ?>
                        <div style="text-align: center; padding: 40px; background: white; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                            <p style="color: #7f8c8d;">No grades found for this student.</p>
                            <button onclick="showAddGradeForm()" class="btn" style="margin-top: 15px;">Add First Grade</button>
                        </div>
                        <?php endif; 
                        mysqli_close($conn);
                        ?>
                    </div>
                    
                    <!-- Add/Edit Grade Form (Hidden by default) -->
                    <div id="gradeFormContainer" style="display: none; margin-top: 30px; background: white; padding: 25px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                        <h3 id="formTitle">Add New Grade</h3>
                        <form id="gradeForm" onsubmit="saveGrade(event)">
                            <input type="hidden" id="grade_id" name="grade_id" value="0">
                            <input type="hidden" name="student_id" value="<?php echo $student_id; ?>">
                            
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 15px;">
                                <div class="form-group">
                                    <label>Subject *</label>
                                    <input type="text" id="subject" name="subject" required>
                                </div>
                                
                                <div class="form-group">
                                    <label>Marks (0-100) *</label>
                                    <input type="number" id="marks" name="marks" min="0" max="100" step="0.01" required>
                                </div>
                                
                                <div class="form-group">
                                    <label>Grade *</label>
                                    <select id="grade" name="grade" required>
                                        <option value="">Select Grade</option>
                                        <option value="A+">A+ (90-100)</option>
                                        <option value="A">A (80-89)</option>
                                        <option value="B+">B+ (70-79)</option>
                                        <option value="B">B (60-69)</option>
                                        <option value="C+">C+ (50-59)</option>
                                        <option value="C">C (40-49)</option>
                                        <option value="D">D (30-39)</option>
                                        <option value="F">F (Below 30)</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label>Semester *</label>
                                    <select id="semester" name="semester" required>
                                        <option value="">Select Semester</option>
                                        <option value="1">Semester 1</option>
                                        <option value="2">Semester 2</option>
                                        <option value="3">Semester 3</option>
                                        <option value="4">Semester 4</option>
                                        <option value="5">Semester 5</option>
                                        <option value="6">Semester 6</option>
                                        <option value="7">Semester 7</option>
                                        <option value="8">Semester 8</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label>Academic Year *</label>
                                    <input type="text" id="academic_year" name="academic_year" value="<?php echo date('Y'); ?>" required>
                                </div>
                            </div>
                            
                            <div style="margin-top: 20px; display: flex; gap: 10px;">
                                <button type="submit" class="btn">Save Grade</button>
                                <button type="button" class="btn" style="background: #95a5a6;" onclick="hideGradeForm()">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div> 


    <div style="margin-top: auto; text-align: center; padding: 20px; color: #000000 !important; font-size: 14px !important; border-top: 1px solid #eee; background: #fff !important;">
        <div style="margin-bottom: 5px; color: #000000 !important;">
            <strong style="color: #000000 !important;">Student Management System</strong>
        </div>
        <div style="color: #000000 !important;">
            © 2026 All rights reserved
        </div>
    </div>
</div> 

<script>
<?php if (!$student): ?>

let liveSearchTimer;
let liveSearchEnabled = true; 


document.addEventListener('DOMContentLoaded', function() {
    
    const inputs = ['search_student_id', 'search_name', 'search_course', 'search_year'];
    inputs.forEach(id => {
        const element = document.getElementById(id);
        if (element) {
            element.addEventListener('input', liveSearchHandler);
        }
    });
    
    
    const yearSelect = document.getElementById('search_year');
    if (yearSelect) {
        yearSelect.addEventListener('change', liveSearchHandler);
    }
    
    // Add Enter key support for search
    const searchInputs = ['search_student_id', 'search_name', 'search_course'];
    searchInputs.forEach(id => {
        const element = document.getElementById(id);
        if (element) {
            element.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    searchStudents();
                }
            });
        }
    });
});

function liveSearchHandler() {
    if (!liveSearchEnabled) return;
    
    clearTimeout(liveSearchTimer);
    liveSearchTimer = setTimeout(searchStudents, 800); // Search after 800ms of no typing
}

function searchStudents() {
    const student_id = document.getElementById('search_student_id').value;
    const name = document.getElementById('search_name').value;
    const course = document.getElementById('search_course').value;
    const year = document.getElementById('search_year').value;
    
    // Check if all fields are empty
    if (!student_id && !name && !course && !year) {
        document.getElementById('studentsList').innerHTML = `
            <div style="text-align: center; padding: 40px; color: #7f8c8d;">
                <p>Start typing to search for students</p>
            </div>
        `;
        return;
    }
    
    document.getElementById('studentsList').innerHTML = `
        <div style="text-align: center; padding: 40px;">
            <div style="display: inline-block; padding: 20px; background: #f8f9fa; border-radius: 10px;">
                <div style="margin-bottom: 10px;">🔍 Searching students...</div>
                <div style="width: 100px; height: 4px; background: #e9ecef; border-radius: 2px; overflow: hidden;">
                    <div style="width: 60%; height: 100%; background: #3498db; animation: loading 1.5s infinite;"></div>
                </div>
            </div>
        </div>
    `;
    
    const formData = new FormData();
    formData.append('student_id', student_id);
    formData.append('name', name);
    formData.append('course', course);
    formData.append('year', year);
    formData.append('action', 'search_students');
    
    fetch('grades_ajax.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        document.getElementById('studentsList').innerHTML = data;
        
        // If no results found
        if (data.includes('No students found')) {
            document.getElementById('studentsList').innerHTML = `
                <div style="text-align: center; padding: 40px; color: #7f8c8d;">
                    <p>No students found matching your criteria.</p>
                </div>
            `;
        }
    })
    .catch(error => {
        document.getElementById('studentsList').innerHTML = `
            <div class="alert error">
                Error: Could not load students. Please try again.
            </div>
        `;
        console.error('Error:', error);
    });
}


function checkIfAllFieldsEmpty() {
    const student_id = document.getElementById('search_student_id').value;
    const name = document.getElementById('search_name').value;
    const course = document.getElementById('search_course').value;
    const year = document.getElementById('search_year').value;
    
    return !student_id && !name && !course && !year;
}

<?php else: ?>

function showAddGradeForm() {
    document.getElementById('formTitle').textContent = 'Add New Grade';
    document.getElementById('gradeForm').reset();
    document.getElementById('grade_id').value = '0';
    document.getElementById('gradeFormContainer').style.display = 'block';
    window.scrollTo({ top: document.getElementById('gradeFormContainer').offsetTop, behavior: 'smooth' });
}

function hideGradeForm() {
    document.getElementById('gradeFormContainer').style.display = 'none';
}

function editGrade(gradeId) {
    // Fetch grade details
    fetch('grades_ajax.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=get_grade&grade_id=' + gradeId
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('formTitle').textContent = 'Edit Grade';
            document.getElementById('grade_id').value = data.grade.id;
            document.getElementById('subject').value = data.grade.subject;
            document.getElementById('marks').value = data.grade.marks;
            document.getElementById('grade').value = data.grade.grade;
            document.getElementById('semester').value = data.grade.semester;
            document.getElementById('academic_year').value = data.grade.academic_year;
            document.getElementById('gradeFormContainer').style.display = 'block';
            window.scrollTo({ top: document.getElementById('gradeFormContainer').offsetTop, behavior: 'smooth' });
        } else {
            alert('Error loading grade: ' + data.message);
        }
    })
    .catch(error => {
        alert('Error: ' + error.message);
    });
}

function saveGrade(event) {
    event.preventDefault();
    
    const form = document.getElementById('gradeForm');
    const formData = new FormData(form);
    formData.append('action', 'save_grade');
    
    fetch('grades_ajax.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload(); 
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        alert('Error: ' + error.message);
    });
}

function deleteGrade(gradeId) {
    if (!confirm('Are you sure you want to delete this grade?')) {
        return;
    }
    
    const formData = new FormData();
    formData.append('action', 'delete_grade');
    formData.append('grade_id', gradeId);
    
    fetch('grades_ajax.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload(); 
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        alert('Error: ' + error.message);
    });
}
<?php endif; ?>


const style = document.createElement('style');
style.textContent = `
    @keyframes loading {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(200%); }
    }
    
    .search-section {
        background: white;
        padding: 30px;
        border-radius: 10px;
        margin-bottom: 20px;
        box-shadow: 0 2px 15px rgba(0,0,0,0.08);
    }
    
    .search-section h3 {
        color: #2c3e50;
        border-bottom: 2px solid #f1f1f1;
        padding-bottom: 15px;
        margin-bottom: 20px;
    }
    
    .form-group {
        margin-bottom: 0;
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
    
    .btn {
        display: inline-block;
        padding: 10px 20px;
        background: #3498db;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        border: none;
        cursor: pointer;
        font-size: 14px;
    }
    
    .btn:hover {
        background: #2980b9;
    }
    
    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        margin: 20px 0;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    
    th, td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }
    
    th {
        background: #2c3e50;
        color: white;
    }
    
    tr:hover {
        background: #f5f5f5;
    }
`;
document.head.appendChild(style);


document.addEventListener('DOMContentLoaded', function() {
    // Add confirmation for delete actions
    const deleteLinks = document.querySelectorAll('a[onclick*="confirm"], button[onclick*="deleteGrade"]');
    deleteLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to delete this item?')) {
                e.preventDefault();
            }
        });
    });
    
   
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0.9';
        }, 3000);
        
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => {
                if (alert.parentNode) {
                    alert.parentNode.removeChild(alert);
                }
            }, 500);
        }, 8000);
    });
});
</script>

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
?>