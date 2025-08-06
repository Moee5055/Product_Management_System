<?php session_start();
if (isset($_SESSION['admin_login_status']) == false) header("location: /pages/admin_login.php") ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Analytics</title>
    <link rel="stylesheet" href="/public/css/styles.css">
    <link rel="stylesheet" href="/public/css/sidebar.css">
    <link rel="stylesheet" href="/public/css/reports.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>
    <div class="container">
        <?php include "../../sidebar.php"; ?>
        <div class="main-content-container">
            <?php include "../../header.php"; ?>
            <div>
                This is the report page.
            </div>
        </div>
    </div>
    <script type="module" src="public/js/index.js"></script>
</body>

</html>