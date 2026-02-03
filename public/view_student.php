<?php
require_once '../includes/header.php';
checkAdmin();

$students = $pdo->query("SELECT * FROM students ORDER BY id DESC")->fetchAll();
?>

<table border="1">
<tr>
    <th>Name</th><th>Email</th><th>Course</th><th>Action</th>
</tr>
<?php foreach ($students as $s): ?>
<tr>
    <td><?= escape($s['name']) ?></td>
    <td><?= escape($s['email']) ?></td>
    <td><?= escape($s['course']) ?></td>
    <td>
        <a href="edit_student.php?id=<?= $s['id'] ?>">Edit</a>
        <a href="delete_student.php?id=<?= $s['id'] ?>">Delete</a>
    </td>
</tr>
<?php endforeach; ?>
</table>

<?php require_once '../includes/footer.php'; ?>
