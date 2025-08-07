<?php session_start();
if (isset($_POST['submit'])) {
    $productName = $_POST['product_name'];
    $category = $_POST['product_category'];
    $stock = $_POST['product_stock'];
    $price = $_POST['product_price'];
    $description =  trim($_POST['product_description']);
    $imagePath = null;
    include "../../connection.php";
    $sql = "INSERT INTO products (category_id, product_name, description, price, stock, image) VALUES
    ('$category', '$productName' ,'$description', '$price', '$stock', '$imagePath')";
    $res = mysqli_query($conn, $sql);
    if ($res) $_SESSION['msg'] = "Hey! Product registered successfully.";
    else $_SESSION['msg'] = "Oops! Product registration failed.";
}
header("location: ./list.php");
