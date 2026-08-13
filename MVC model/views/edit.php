<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>
<h1>Update Student</h1>
<?php if (!empty($fail)): ?>
<p style="color:red;">
    <?= $fail ?>
</p>
<?php endif; ?>
<form method="POST">
    <label>Name</label><br>
    <input type="text" name="name" value="<?= $student['name'] ?>">
    <?= $error['name'] ?? '' ?>
    <br><br>
    <label>Email</label><br>
    <input type="email" name="email" value="<?= $student['email'] ?>">
    <?= $error['email'] ?? '' ?>
    <br><br>
    <label>Phone</label><br>
    <input type="text" name="phone" value="<?= $student['phone'] ?>">
    <?= $error['phone'] ?? '' ?>
    <br><br>
    <label>Course</label><br>
    <select name="course">
        <option value="">Select Course</option>
        <option value="BBA"
            <?= $student['course'] == 'BBA' ? 'selected' : '' ?>>
            BBA
        </option>
        <option value="BITM"
            <?= $student['course'] == 'BITM' ? 'selected' : '' ?>>
            BITM
        </option>
        <option value="BHM"
            <?= $student['course'] == 'BHM' ? 'selected' : '' ?>>
            BHM
        </option>
    </select>
    <?= $error['course'] ?? '' ?>
    <br><br>
    <label>Username</label><br>
    <input type="text" name="username" value="<?= $student['username'] ?>">
    <?= $error['username'] ?? '' ?>
    <br><br>
    <label>Password</label><br>
    <input type="password" name="password" value="<?= $student['password'] ?>">
    <?= $error['password'] ?? '' ?>
    <br><br>
    <label>Semester</label><br>
    <input type="text" name="semester" value="<?= $student['semester'] ?>">
    <?= $error['semester'] ?? '' ?>
    <br><br>
    <button type="submit">Update</button>
</form>
<br>
<a href="index.php?action=display">Back to Students</a>
</body>
</html>