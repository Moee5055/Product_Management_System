<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="src/public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>
    <div class="container">
        <div class="sidebar-container">
            <?php include "sidebar.php"; ?>
        </div>
        <div class="main-content-container">
            <?php include "header.php";
            include "pages/profile_setting.php" ?>
        </div>
    </div>
</body>

</html>