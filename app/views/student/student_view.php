<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Profile</title>

<link rel="stylesheet" href="/student_management/assets/css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>

<body>

<?php include __DIR__ . "/../../../includes/flash_message.php"; ?>

<div class="page-center">
<div class="container profile-table-container">

<div class="profile-actions top">

    <?php if ($_SESSION['accessrole'] === 'student'): ?>

        <a href="/student_management/public/index.php?page=student_dashboard"
           class="btn btn-secondary">
            Back to Dashboard
        </a>

    <?php else: ?>

        <a href="/student_management/public/index.php?page=students"
           class="btn btn-secondary">
            Back to Student List
        </a>

    <?php endif; ?>

</div>

<h2>Student Information</h2>

<table class="profile-table">
<tbody>
<tr>
    <th>Student ID</th>
    <td><?= htmlspecialchars($student['STUDENTID']) ?></td>
</tr>
<tr>
    <th>Full Name</th>
    <td><?= htmlspecialchars($student['FULLNAME']) ?></td>
</tr>
<tr>
    <th>Address Line 1</th>
    <td><?= htmlspecialchars($student['ADDRESS1']) ?></td>
</tr>
<tr>
    <th>Address Line 2</th>
    <td><?= htmlspecialchars($student['ADDRESS2']) ?></td>
</tr>
<tr>
    <th>Postcode</th>
    <td><?= htmlspecialchars($student['POSTCODE']) ?></td>
</tr>
<tr>
    <th>City</th>
    <td><?= htmlspecialchars($student['CITY']) ?></td>
</tr>
<tr>
    <th>State</th>
    <td><?= htmlspecialchars($student['STATE']) ?></td>
</tr>
<tr>
    <th>Gender</th>
    <td><?= htmlspecialchars($student['GENDER']) ?></td>
</tr>
<tr>
    <th>Race</th>
    <td><?= htmlspecialchars($student['RACE']) ?></td>
</tr>
<tr>
    <th>Religion</th>
    <td><?= htmlspecialchars($student['RELIGION']) ?></td>
</tr>
<tr>
    <th>Contact No</th>
    <td><?= htmlspecialchars($student['CONTACTNO']) ?></td>
</tr>
<tr>
    <th>Email</th>
    <td><?= htmlspecialchars($student['EMAIL']) ?></td>
</tr>
<tr>
    <th>Marks</th>
    <td><?= htmlspecialchars($student['MARKS'] ?? '-') ?></td>
</tr>
</tbody>
</table>



</div>
</div>

</body>
</html>
