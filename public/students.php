<?php
require_once '../includes/auth.php';
requireAdmin(); 

require_once '../config/db.php';
require_once '../includes/header.php';

$conn = getDB();


$result = mysqli_query($conn, "SELECT * FROM students ORDER BY id ASC");
?>

<div class="card">
    <h1>Students List</h1>

    <div style="margin: 20px 0;">
        <a href="add.php" class="btn">Add New Student</a>
    </div>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <div style="overflow-x: auto;">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Student ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Course</th>
                    <th>Year</th>
                    <th>Enrollment Date</th>
                    <th>Actions</th>
                </tr>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['student_id']); ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                    <td><?php echo htmlspecialchars($row['course']); ?></td>
                    <td><?php echo htmlspecialchars($row['year']); ?></td>
                    <td><?php echo htmlspecialchars($row['enrollment_date']); ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn" style="padding: 5px 10px; font-size: 12px; margin: 2px;">Edit</a>
                        <a href="delete.php?id=<?php echo $row['id']; ?>" 
                           class="btn" 
                           style="background: #e74c3c; padding: 5px 10px; font-size: 12px; margin: 2px;"
                           onclick="return confirm('Are you sure you want to delete this student?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    <?php else: ?>
        <p>No students found. <a href="add.php">Add your first student</a></p>
    <?php endif; ?>
</div>


<?php
mysqli_close($conn);
require_once '../includes/footer.php';
?>