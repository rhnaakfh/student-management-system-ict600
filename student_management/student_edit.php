<?php
session_start();
require_once "db.php";

/* =========================
   AUTH GUARD (ADMIN ONLY)
========================= */
if (!isset($_SESSION['userid']) || $_SESSION['accessrole'] !== 'admin') {
    header("Location: student_list.php");
    exit;
}

/* =========================
   GET STUDENT ID
========================= */
$id = $_GET['id'] ?? '';
if ($id === '') {
    header("Location: student_list.php");
    exit;
}

/* =========================
   FETCH STUDENT DATA
========================= */
$stmt = mysqli_prepare(
    $conn,
    "SELECT *
     FROM STUDENT
     WHERE STUDENTID = ?"
);
mysqli_stmt_bind_param($stmt, "s", $id);
mysqli_stmt_execute($stmt);
$result  = mysqli_stmt_get_result($stmt);
$student = mysqli_fetch_assoc($result);

if (!$student) {
    echo "Student not found.";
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
<?php include "includes/flash_message.php"; ?>

<div class="page-center">
<div class="container" style="max-width:700px;">

<div class="page-actions">
    <a href="student_list.php" class="btn btn-secondary">
        ← Back to Student List
    </a>
</div>

<h2>Edit Student Information</h2>

<form method="POST" action="student_update.php">

<input type="hidden" name="studentid"
       value="<?= htmlspecialchars($student['STUDENTID']) ?>">

<!-- STUDENT ID (READ ONLY) -->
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
    <input type="text" name="address1" required
           value="<?= htmlspecialchars($student['ADDRESS1']) ?>">
</div>

<div class="form-group">
    <label>Address Line 2</label>
    <input type="text" name="address2"
           value="<?= htmlspecialchars($student['ADDRESS2']) ?>">
</div>

<div class="form-group">
    <label>Postcode</label>
    <input type="text" name="postcode" required
           value="<?= htmlspecialchars($student['POSTCODE']) ?>">
</div>

<div class="form-group">
    <label>City</label>
    <input type="text" name="city" required
           value="<?= htmlspecialchars($student['CITY']) ?>">
</div>

<div class="form-group">
    <label>State</label>
    <input type="text" name="state" required
           value="<?= htmlspecialchars($student['STATE']) ?>">
</div>

<div class="form-group">
    <label>Gender</label>
    <select name="gender" required>
        <option value="M" <?= $student['GENDER'] === 'M' ? 'selected' : '' ?>>Male</option>
        <option value="F" <?= $student['GENDER'] === 'F' ? 'selected' : '' ?>>Female</option>
    </select>
</div>

<div class="form-group">
    <label>Race</label>
    <select name="race" required>
        <option value="Malay"   <?= $student['RACE'] === 'Malay' ? 'selected' : '' ?>>Malay</option>
        <option value="Chinese" <?= $student['RACE'] === 'Chinese' ? 'selected' : '' ?>>Chinese</option>
        <option value="Indian"  <?= $student['RACE'] === 'Indian' ? 'selected' : '' ?>>Indian</option>
        <option value="Others"  <?= $student['RACE'] === 'Others' ? 'selected' : '' ?>>Others</option>
    </select>
</div>

<div class="form-group">
    <label>Religion</label>
    <select name="religion" required>
        <option value="Islam" <?= $student['RELIGION'] === 'Islam' ? 'selected' : '' ?>>Islam</option>
        <option value="Christian" <?= $student['RELIGION'] === 'Christian' ? 'selected' : '' ?>>Christian</option>
        <option value="Buddha" <?= $student['RELIGION'] === 'Buddha' ? 'selected' : '' ?>>Buddha</option>
        <option value="Hindu" <?= $student['RELIGION'] === 'Hindu' ? 'selected' : '' ?>>Hindu</option>
        <option value="Others" <?= $student['RELIGION'] === 'Others' ? 'selected' : '' ?>>Others</option>
    </select>
</div>

<div class="form-group">
    <label>Contact Number</label>
    <input type="text" name="contactno" required
           value="<?= htmlspecialchars($student['CONTACTNO']) ?>">
</div>

<div class="form-group">
    <label>Email</label>
    <input type="email" name="email" required
           value="<?= htmlspecialchars($student['EMAIL']) ?>">
</div>

<div class="form-group">
    <label>Marks</label>
    <input type="number" name="marks" step="0.01"
           value="<?= htmlspecialchars($student['MARKS']) ?>">
</div>

<button type="submit" class="btn btn-primary btn-full">
    Update Student
</button>

<a href="student_list.php" class="btn btn-light btn-full" style="margin-top:10px;">
    Cancel
</a>

</form>

</div>
</div>

</body>
</html>
