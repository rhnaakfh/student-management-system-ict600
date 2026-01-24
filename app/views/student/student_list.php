<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$role = $_SESSION['accessrole'] ?? 'student';

/* =========================
   PAGINATION STATE
   (Passed from controller)
========================= */
$page = $currentPage ?? 1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Management</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="/student_management/assets/css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>

<body>

<div class="page-center">
<div class="container table-container">

<!-- =========================
     PAGE NAVIGATION
========================= -->
<div class="page-actions">
    <a href="/student_management/public/index.php?page=dashboard"
       class="btn btn-secondary">
        Back to Dashboard
    </a>
</div>

<h2>Student Records List</h2>

<!-- =========================
     TOOLBAR
========================= -->
<div class="table-toolbar">

    <form method="GET" action="/student_management/public/index.php" class="search-form">
        <input type="hidden" name="page" value="students">

        <input type="text"
               name="search"
               placeholder="Search by Student ID or Name"
               value="<?= htmlspecialchars($search ?? '') ?>">

        <button type="submit" class="btn btn-secondary">
            Search
        </button>

        <a href="/student_management/public/index.php?page=students"
           class="btn btn-light">
            Reset
        </a>
    </form>

    <?php if ($role === 'admin'): ?>
        <a href="/student_management/public/index.php?page=student_add"
           class="btn btn-primary">
            + Add Student
        </a>
    <?php endif; ?>

</div>

<!-- =========================
     STUDENT TABLE
========================= -->
<table>
<thead>
<tr>
    <th>No</th>
    <th>Student ID</th>
    <th>Full Name</th>
    <th>Gender</th>
    <th>Religion</th>
    <th>Marks</th>
    <th>Action</th>
</tr>
</thead>

<tbody>
<?php if ($students && $students->num_rows > 0): ?>
<?php
$no = (($page - 1) * 10) + 1;
while ($row = $students->fetch_assoc()):
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= htmlspecialchars($row['STUDENTID']) ?></td>
    <td><?= htmlspecialchars($row['FULLNAME']) ?></td>
    <td><?= htmlspecialchars($row['GENDER']) ?></td>
    <td><?= htmlspecialchars($row['RELIGION']) ?></td>
    <td><?= htmlspecialchars($row['MARKS'] ?? '-') ?></td>

    <td class="action-cell">
        <div class="dropdown">
            <button type="button" class="dropdown-toggle">
                Actions ▾
            </button>

            <div class="dropdown-menu">
                <a href="/student_management/public/index.php?page=student_view&id=<?= $row['STUDENTID'] ?>">
                    View
                </a>

                <?php if ($role === 'admin'): ?>
                    <a href="/student_management/public/index.php?page=student_edit&id=<?= $row['STUDENTID'] ?>">
                        Edit
                    </a>

                    <a href="#"
                       class="danger delete-btn"
                       data-url="/student_management/public/index.php?page=student_delete&id=<?= $row['STUDENTID'] ?>"
                       data-name="<?= htmlspecialchars($row['FULLNAME']) ?>"
                       data-id="<?= htmlspecialchars($row['STUDENTID']) ?>">
                        Delete
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr>
    <td colspan="7" class="no-data">
        No student records found.
    </td>
</tr>
<?php endif; ?>
</tbody>
</table>

<!-- =========================
     PAGINATION
========================= -->
<?php if ($totalPages > 1): ?>
<div class="pagination">

<?php if ($page > 1): ?>
<a class="page-link"
   href="/student_management/public/index.php?page=students&search=<?= urlencode($search ?? '') ?>&p=<?= $page - 1 ?>">
    Prev
</a>
<?php endif; ?>

<?php
$start = max(1, $page - 2);
$end   = min($totalPages, $page + 2);
for ($i = $start; $i <= $end; $i++):
?>
<a class="page-link <?= ($i === $page) ? 'active' : '' ?>"
   href="/student_management/public/index.php?page=students&search=<?= urlencode($search ?? '') ?>&p=<?= $i ?>">
    <?= $i ?>
</a>
<?php endfor; ?>

<?php if ($page < $totalPages): ?>
<a class="page-link"
   href="/student_management/public/index.php?page=students&search=<?= urlencode($search ?? '') ?>&p=<?= $page + 1 ?>">
    Next
</a>
<?php endif; ?>

</div>
<?php endif; ?>

</div>
</div>

<!-- =========================
     DELETE CONFIRM MODAL
========================= -->
<div class="modal-overlay" id="deleteModal">
    <div class="modal-box">
        <h3>Confirm Deletion</h3>
        <p id="deleteMessage"></p>

        <div class="modal-actions">
            <button class="btn btn-secondary" id="cancelDelete">
                Cancel
            </button>
            <a href="#" class="btn btn-danger" id="confirmDelete">
                Delete
            </a>
        </div>
    </div>
</div>

<!-- =========================
     JS LOGIC
========================= -->
<script>
const modal = document.getElementById('deleteModal');
const confirmBtn = document.getElementById('confirmDelete');
const cancelBtn = document.getElementById('cancelDelete');
const message = document.getElementById('deleteMessage');

document.querySelectorAll('.delete-btn').forEach(btn => {
    btn.addEventListener('click', function (e) {
        e.preventDefault();

        message.innerHTML =
            `Are you sure you want to delete the following student?<br><br>
             <strong>Student ID:</strong> ${this.dataset.id}<br>
             <strong>Name:</strong> ${this.dataset.name}`;

        confirmBtn.href = this.dataset.url;
        modal.classList.add('active');
    });
});

cancelBtn.addEventListener('click', () => {
    modal.classList.remove('active');
});

modal.addEventListener('click', e => {
    if (e.target === modal) {
        modal.classList.remove('active');
    }
});
</script>

</body>
</html>
