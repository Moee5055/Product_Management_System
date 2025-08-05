<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Default Title'; ?></title>
    <link rel="stylesheet" href="/public/css/styles.css">
    <link rel="stylesheet" href="/public/css/sidebar.css">
    <link rel="stylesheet" href="/public/css/products.css">
    <link rel="stylesheet" href="/public/css/vendor_profile_setting.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>
    <div class="container">
        <?php include "sidebar.php"; ?>
        <div class="main-content-container">
            <?php include "header.php";
            if (!empty($pageContent)) include $pageContent; ?>
        </div>
    </div>
    <script type="module" src="public/js/index.js"></script>
</body>

</html>