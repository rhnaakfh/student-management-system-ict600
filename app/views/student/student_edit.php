<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['userid']) || $_SESSION['accessrole'] !== 'admin') {
    header("Location: /student_management/public/index.php?page=login");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Student Information</title>

<link rel="stylesheet" href="/student_management/assets/css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>

<body>

<?php include __DIR__ . "/../../../includes/flash_message.php"; ?>

<div class="page-center">
<div class="container" style="max-width:700px;">

<div class="page-actions">
    <a href="/student_management/public/index.php?page=students"
       class="btn btn-secondary">
        Back to Student List
    </a>
</div>

<h2>Edit Student Information</h2>

<form method="POST"
      action="/student_management/public/index.php?page=student_update">

<input type="hidden" name="studentid"
       value="<?= htmlspecialchars($student['STUDENTID']) ?>">

<div class="form-group">
    <label>Student ID</label>
    <input type="text"
           value="<?= htmlspecialchars($student['STUDENTID']) ?>"
           disabled>
</div>

<div class="form-group">
    <label>Full Name</label>
    <input type="text" name="fullname" required
           value="<?= htmlspecialchars($student['FULLNAME']) ?>">
</div>

<div class="form-group">
    <label>Address Line 1</label>
    <input type="text" name="address1"
           value="<?= htmlspecialchars($student['ADDRESS1']) ?>">
</div>

<div class="form-group">
    <label>Address Line 2</label>
    <input type="text" name="address2"
           value="<?= htmlspecialchars($student['ADDRESS2']) ?>">
</div>

<div class="form-group">
    <label>Postcode</label>
    <input type="text" name="postcode"
           value="<?= htmlspecialchars($student['POSTCODE']) ?>">
</div>

<div class="form-group">
    <label>City</label>
    <input type="text" name="city"
           value="<?= htmlspecialchars($student['CITY']) ?>">
</div>

<div class="form-group">
    <label>State</label>
    <input type="text" name="state"
           value="<?= htmlspecialchars($student['STATE']) ?>">
</div>

<div class="form-group">
    <label>Gender</label>
    <select name="gender">
        <option value="M" <?= $student['GENDER']==='M'?'selected':'' ?>>Male</option>
        <option value="F" <?= $student['GENDER']==='F'?'selected':'' ?>>Female</option>
    </select>
</div>

<div class="form-group">
    <label>Race</label>
    <input type="text" name="race"
           value="<?= htmlspecialchars($student['RACE']) ?>">
</div>

<div class="form-group">
    <label>Religion</label>
    <input type="text" name="religion"
           value="<?= htmlspecialchars($student['RELIGION']) ?>">
</div>

<div class="form-group">
    <label>Contact No</label>
    <input type="text" name="contactno"
           value="<?= htmlspecialchars($student['CONTACTNO']) ?>">
</div>

<div class="form-group">
    <label>Email</label>
    <input type="email" name="email"
           value="<?= htmlspecialchars($student['EMAIL']) ?>">
</div>

<div class="form-group">
    <label>Marks</label>
    <input type="number" step="0.01" name="marks"
           value="<?= htmlspecialchars($student['MARKS']) ?>">
</div>

<button type="submit" class="btn btn-primary btn-full">
    Update Student
</button>

</form>

</div>
</div>

</body>
</html>
