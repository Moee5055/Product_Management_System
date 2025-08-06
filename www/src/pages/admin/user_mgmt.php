<?php session_start();
if (isset($_SESSION['admin_login_status']) == false) header("location: /pages/admin_login.php")
