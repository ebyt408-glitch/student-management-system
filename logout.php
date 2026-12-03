<?php
session_start();

session_unset();
session_destroy();

header("Location: http://localhost/studentregistration/login.php");
exit();
?>