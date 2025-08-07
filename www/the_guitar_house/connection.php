<?php
$host = "mysql"; //localhost/IP(127.0.0.1)
$dbuser = "moee"; //Default of MySQL
$dbpwd = "moee1149"; //Default empty on XAMPP MySQL
$dbname = "guitar_house_db"; //Create DB on MySQL

// mysqli_connect() method, mysqli object instance
// $conn = mysqli_connect();

$conn = new mysqli($host, $dbuser, $dbpwd, $dbname);

if (!$conn) die("Oops! Database connection failed.");
