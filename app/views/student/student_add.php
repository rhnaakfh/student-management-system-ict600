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
<title>Add Student</title>

<link rel="stylesheet" href="/student_management/assets/css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>

<body>

<?php include __DIR__ . "/../../../includes/flash_message.php"; ?>

<div class="page-center">
<div class="container" style="max-width:800px;">

<div class="page-actions">
    <a href="/student_management/public/index.php?page=students"
       class="btn btn-secondary">
        Back to Student List
    </a>
</div>

<h2>Add Student</h2>

<form method="POST"
      action="/student_management/public/index.php?page=student_store">

<div class="form-group">
    <label>Student ID</label>
    <input type="text" name="STUDENTID" required>
</div>

<div class="form-group">
    <label>Full Name</label>
    <input type="text" name="FULLNAME" required>
</div>

<div class="form-group">
    <label>Address Line 1</label>
    <input type="text" name="ADDRESS1">
</div>

<div class="form-group">
    <label>Address Line 2</label>
    <input type="text" name="ADDRESS2">
</div>

<div class="form-group">
    <label>Postcode</label>
    <input type="text" name="POSTCODE">
</div>

<div class="form-group">
    <label>City</label>
    <input type="text" name="CITY">
</div>

<div class="form-group">
    <label>State</label>
    <input type="text" name="STATE">
</div>

<div class="form-group">
    <label>Gender</label>
    <select name="GENDER" required>
        <option value="">-- Select Gender --</option>
        <option value="M">Male</option>
        <option value="F">Female</option>
    </select>
</div>

<div class="form-group">
    <label>Race</label>
    <input type="text" name="RACE">
</div>

<div class="form-group">
    <label>Religion</label>
    <input type="text" name="RELIGION">
</div>

<div class="form-group">
    <label>Contact No</label>
    <input type="text" name="CONTACTNO">
</div>

<div class="form-group">
    <label>Email</label>
    <input type="email" name="EMAIL">
</div>

<button type="submit" class="btn btn-primary btn-full">
    Save Student
</button>

</form>

</div>
</div>

</body>
</html>
