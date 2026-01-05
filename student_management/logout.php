<?php
session_start();
session_destroy();

header("Location: /student_management/login.php");
exit;
