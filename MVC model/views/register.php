<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
</head>
<body>
<h1>Student Registration Form</h1>
<?php if (!empty($success)): ?>
    <p style="color:green;">
        <?= $success ?>
    </p>
<?php endif; ?>

<?php if (!empty($fail)): ?>
    <p style="color:red;">
        <?= $fail ?>
    </p>
<?php endif; ?>

<form method="POST">
    <label>Name</label><br>
    <input type="text" name="name" value="<?= $name ?? '' ?>">
    <?= $error['name'] ?? '' ?>
    <br><br>
    <label>Email</label><br>
    <input type="email" name="email" value="<?= $email ?? '' ?>">
    <?= $error['email'] ?? '' ?>
    <br><br>
    <label>Phone</label><br>
    <input type="text" name="phone" value="<?= $phone ?? '' ?>">
    <?= $error['phone'] ?? '' ?>
    <br><br>
    <label>Course</label><br>
    <select name="course">
        <option value="">Select Course</option>
        <option value="BBA"
            <?= ($course ?? '') == 'BBA' ? 'selected' : '' ?>>
            BBA
        </option>
        <option value="BITM"
            <?= ($course ?? '') == 'BITM' ? 'selected' : '' ?>>
            BITM
        </option>
        <option value="BHM"
            <?= ($course ?? '') == 'BHM' ? 'selected' : '' ?>>
            BHM
        </option>
    </select>
    <?= $error['course'] ?? '' ?>
    <br><br>
    <label>Username</label><br>
    <input type="text" name="username" value="<?= $username ?? '' ?>">
    <?= $error['username'] ?? '' ?>
    <br><br>
    <label>Password</label><br>
    <input type="password" name="password" value="<?= $password ?? '' ?>">
    <?= $error['password'] ?? '' ?>
    <br><br>
    <label>Semester</label><br>
    <input type="text" name="semester" value="<?= $semester ?? '' ?>">
    <?= $error['semester'] ?? '' ?>
    <br><br>
    <button type="submit">Register</button>
</form><br>
<a href="index.php?action=display">View Students</a>
</body>
</html>