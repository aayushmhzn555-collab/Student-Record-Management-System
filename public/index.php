<?php
require_once '../includes/header.php';
?>

<h1>Welcome to Student Management System</h1>
<p>A system for managing student records efficiently.</p>

<?php if (!isset($_SESSION['user_id'])): ?>
    <div style="margin: 30px 0;">
        <a href="login.php" class="btn">Login as Admin</a>
        <a href="login.php" class="btn" style="background: #95a5a6;">Login as Student</a>
    </div>
    
    <h2>Features:</h2>
    <ul>
        <li>Admin: Add, edit, delete student records</li>
        <li>Admin: Search students with multiple criteria</li>
        <li>Student: View personal information</li>
        <li>Secure authentication system</li>
        <li>Database management with MySQL</li>
    </ul>
<?php else: ?>
    <div style="margin: 30px 0;">
        <a href="dashboard.php" class="btn">Go to Dashboard</a>
    </div>
<?php endif; ?>

<?php
require_once '../includes/footer.php';
?>