<?php session_start();
if (isset($_POST['submit'])) {
    $user_id = $_POST['user_id'];
    $fname = $_POST['fullname'];
    $phone = $_POST['phone'];
    $addr = $_POST['address'];

    include "../../connection.php";
    $sql = "UPDATE users SET user_name='$fname', phone='$phone', address='$addr' WHERE user_id=$user_id";
    $res = mysqli_query($conn, $sql);
    if ($res) $_SESSION['msg'] = "Hey! User updated successfully.";
    else $_SESSION['msg'] = "Oops! User updation failed.";
}
header("location: ./list.php");
