<?php session_start();
if (isset($_POST['submit'])) {
    $product_id = $_POST['product_id'];
    $productName = $_POST['product_name'];
    $stock = $_POST['product_stock'];
    $price = $_POST['product_price'];
    $description =  trim($_POST['product_description']);
    $imagePath = null;

    include "../../connection.php";
    $sql = "UPDATE products SET product_name='$productName', description='$description', price='$price', stock='$stock' WHERE product_id=$product_id";
    $res = mysqli_query($conn, $sql);
    if ($res) $_SESSION['msg'] = "Hey! Product updated successfully.";
    else $_SESSION['msg'] = "Oops! Product updation failed.";
}
header("location: ./list.php");
