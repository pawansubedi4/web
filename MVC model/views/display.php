<!DOCTYPE html>
<html>
<head>
    <title>Student Records</title>
</head>
<body>
<h1>Student Records</h1>
<a href="index.php?action=register">Add Student</a>
<br><br>
<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Course</th>
    <th>Username</th>
    <th>Password</th>
    <th>Semester</th>
    <th>Action</th>
</tr>
<?php foreach ($students as $student): ?>
<tr>
    <td><?= $student['id'] ?></td>
    <td><?= $student['name'] ?></td>
    <td><?= $student['email'] ?></td>
    <td><?= $student['phone'] ?></td>
    <td><?= $student['course'] ?></td>
    <td><?= $student['username'] ?></td>
    <td><?= $student['password'] ?></td>
    <td><?= $student['semester'] ?></td>
    <td>
        <a href="index.php?action=edit&id=<?= $student['id'] ?>">Edit</a>
        |
        <a href="index.php?action=delete&id=<?= $student['id'] ?>"
            onclick="return confirm('Are you sure to delete?')">Delete</a>
    </td>
</tr>
<?php endforeach; ?>
</table>
</body>
</html>