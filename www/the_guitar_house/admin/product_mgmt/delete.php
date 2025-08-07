<?php session_start();
if (isset($_SESSION['login_status']) == false) header("location: ./login.php");

$product_id = $_GET['product_id'];
include "../../connection.php";
$sql = "DELETE FROM products WHERE product_id=$product_id";

$res = mysqli_query($conn, $sql);
if ($res) $_SESSION['msg'] = "Product deleted successfully.";
else $_SESSION['msg'] = "Product deletion failed.";

header("location: ./list.php");
