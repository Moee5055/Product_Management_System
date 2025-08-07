<?php session_start();
if (isset($_SESSION['login_status']) == false) header("location: ./login.php");

$user_id = $_GET['user_id'];
include "../../connection.php";
$sql = "DELETE FROM users WHERE user_id=$user_id";

$res = mysqli_query($conn, $sql);
if ($res) $_SESSION['msg'] = "User deleted successfully.";
else $_SESSION['msg'] = "User deletion failed.";

header("location: ./list.php");
