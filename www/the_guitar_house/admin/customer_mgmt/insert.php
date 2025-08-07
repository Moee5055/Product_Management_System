<?php session_start();
if (isset($_POST['submit'])) {
    $fname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $pwd = $_POST['password'];
    $cpwd = $_POST['cpassword'];
    $addr = $_POST['address'];
    $agree = $_POST['agree'];

    if ($pwd == $cpwd) {
        $hashedPwd = sha1($pwd);

        include "../../connection.php";
        $sql = "INSERT INTO customers (customer_name, email, password, phone,  address)
                VALUES ('$fname', '$email', '$hashedPwd', '$phone', '$addr')";
        $res = mysqli_query($conn, $sql);
        if ($res) $_SESSION['msg'] = "Hey! User registered successfully.";
        else $_SESSION['msg'] = "Oops! User registration failed.";
    } else {
        $_SESSION['msg'] = "Oops! Password not matched.";
    }
}
header("location: ./list.php");
