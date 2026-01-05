<?php
if (isset($_SESSION['flash'])):
    $type = $_SESSION['flash']['type'];   // success | error | warning
    $msg  = $_SESSION['flash']['message'];
?>
<div class="flash flash-<?= $type ?>" id="flashMessage">
    <?= htmlspecialchars($msg) ?>
</div>

<script>
setTimeout(() => {
    const flash = document.getElementById('flashMessage');
    if (flash) flash.classList.add('hide');
}, 2500);
</script>

<?php
unset($_SESSION['flash']); // show once only
endif;
?>
