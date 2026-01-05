<?php
session_start();
require_once "db.php";

/* =========================
   AUTH GUARD
========================= */
if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit;
}

$role = $_SESSION['accessrole'] ?? 'student';

/* =========================
   PAGINATION SETTINGS
========================= */
$limit = 10;
$page = (isset($_GET['page']) && is_numeric($_GET['page']))
    ? (int)$_GET['page']
    : 1;

$offset = ($page - 1) * $limit;

/* =========================
   SEARCH FILTER
========================= */
$search = $_GET['search'] ?? '';
$where  = '';

if ($search !== '') {
    $safe = mysqli_real_escape_string($conn, $search);
    $where = "WHERE STUDENTID LIKE '%$safe%'
              OR FULLNAME LIKE '%$safe%'";
}

/* =========================
   TOTAL ROW COUNT
========================= */
$countSql = "SELECT COUNT(*) AS total FROM STUDENT $where";
$countResult = mysqli_query($conn, $countSql);
$totalRows = mysqli_fetch_assoc($countResult)['total'];
$totalPages = ceil($totalRows / $limit);

/* =========================
   FETCH STUDENTS
========================= */
$sql = "
    SELECT
        STUDENTID,
        FULLNAME,
        GENDER,
        RELIGION,
        MARKS
    FROM STUDENT
    $where
    ORDER BY FULLNAME ASC
    LIMIT $limit OFFSET $offset
";
$result = mysqli_query($conn, $sql);
$no = $offset + 1;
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
<?php
$homePage = ($role === 'admin')
    ? '/dashboard.php'
    : '/student_dashboard.php';
?>

<div class="page-actions">
    <a href="<?= $homePage ?>" class="btn btn-secondary">
        ← Back to Home
    </a>
</div>

<h2>Student Records List</h2>

<!-- =========================
     TOOLBAR
========================= -->
<div class="table-toolbar">

    <form method="GET" class="search-form">
        <input type="text"
               id="searchInput"
               name="search"
               placeholder="Search by Student ID or Name"
               value="<?= htmlspecialchars($search) ?>">

        <button type="submit" class="btn btn-secondary">
            Search
        </button>

        <a href="student_list.php" class="btn btn-light">
            Reset
        </a>
    </form>

    <?php if ($role === 'admin'): ?>
        <a href="student_add.php" class="btn btn-primary">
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
<?php if (mysqli_num_rows($result) > 0): ?>
<?php while ($row = mysqli_fetch_assoc($result)): ?>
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

                <a href="student_view.php?id=<?= $row['STUDENTID'] ?>">
                    View
                </a>

                <?php if ($role === 'admin'): ?>
                    <a href="student_edit.php?id=<?= $row['STUDENTID'] ?>">
                        Edit
                    </a>

                <a href="#"
                class="danger delete-btn"
                data-url="student_delete.php?id=<?= $row['STUDENTID'] ?>"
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
   href="?search=<?= urlencode($search) ?>&page=<?= $page - 1 ?>">
    Prev
</a>
<?php endif; ?>

<?php
$start = max(1, $page - 2);
$end   = min($totalPages, $page + 2);
for ($i = $start; $i <= $end; $i++):
?>
<a class="page-link <?= ($i === $page) ? 'active' : '' ?>"
   href="?search=<?= urlencode($search) ?>&page=<?= $i ?>">
    <?= $i ?>
</a>
<?php endfor; ?>

<?php if ($page < $totalPages): ?>
<a class="page-link"
   href="?search=<?= urlencode($search) ?>&page=<?= $page + 1 ?>">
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

        <p id="deleteMessage">
            Are you sure you want to delete this student?
        </p>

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
// Auto reset search
const searchInput = document.getElementById('searchInput');
searchInput.addEventListener('input', function () {
    if (this.value.trim() === '') {
        window.location.href = 'student_list.php';
    }
});

// Delete modal logic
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
