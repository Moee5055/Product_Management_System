<?php session_start();
if (isset($_SESSION['admin_login_status']) == false) header("location: /auth/admin_login.php") ?>

<?php include "./header.php"; ?>
<div class="customer_mgmt">
    <h1 class="page-title">Welcome to Product Management</h1>
    <div class="text-box">
        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Ipsum molestias voluptas voluptatibus quod ducimus eum eius minima hic sint reiciendis.</p>
    </div>
    <div class="btn-group">
        <a href="./add_new_product.php" title="Register User" class="btn btn--secondary">Add New Product</a>
        <a href="./list.php" title="All User" class="text-link">&rarrb; View Products</a>
        <!--  Class naming: BEM techniques -->
    </div>
</div>
<?php include("./footer.php"); ?>