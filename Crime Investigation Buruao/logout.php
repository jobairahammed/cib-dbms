<?php
session_start();
session_destroy();
unset($_SESSION['User_Name']);
header("location: LoginAdmin.php");
exit();
?>