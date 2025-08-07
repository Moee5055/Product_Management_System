<?php session_start();

$user_id = $_GET['customer_id'];
include "../../connection.php";
$sql = "DELETE FROM customers WHERE customer_id=$user_id";

$res = mysqli_query($conn, $sql);
if ($res) $_SESSION['msg'] = "User deleted successfully.";
else $_SESSION['msg'] = "User deletion failed.";

header("location: ./list.php");
