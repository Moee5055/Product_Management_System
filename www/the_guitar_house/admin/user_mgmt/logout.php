<?php session_start();
$_SESSION['login_status'] = false;

session_destroy();
header("location: ./login.php");
