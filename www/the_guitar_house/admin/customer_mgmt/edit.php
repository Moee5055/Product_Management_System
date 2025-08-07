<?php session_start();

include "../../connection.php";
if (!isset($_GET['customer_id'])) {
    header("location: ./list.php");
    $_SESSION['msg'] = "User id not found.";
}
$user_id = $_GET['customer_id'];
$sql = "SELECT customer_name, phone, email, address FROM customers WHERE customer_id=$user_id";
$res = mysqli_query($conn, $sql);
include "./header.php";
?>

<div class="customer_mgmt form-box">
    <h1 class="page-title">Update User</h1>
    <?php if ($res):
        while ($data = mysqli_fetch_assoc($res)):
            $fname = isset($data['customer_name']) ? $data['customer_name'] : "";
            $ph = isset($data['phone']) ? $data['phone'] : "";
            $email = isset($data['email']) ? $data['email'] : "";
            $addr = isset($data['address']) ? $data['address'] : "";
    ?>
            <form action="./update.php" method="POST" name="user_form" enctype="multipart/form-data" novalidate>
                <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
                <div class="field-group input-group">
                    <label for="fname">Fullname</label>
                    <input type="text" id="fname" name="fullname" value="<?php echo $fname; ?>">
                </div>
                <div class="field-group">
                    <label for="phone">Phone</label>
                    <input type="text" id="phone" name="phone" value="<?php echo $ph; ?>">
                </div>
                <div class="field-group">
                    <label for="email">E-Mail</label>
                    <input type="text" id="email" name="email" value="<?php echo $email; ?>" disabled>
                </div>
                <div class="field-group" style="margin-bottom: 20px;">
                    <label for="addr">Address</label>
                    <input type="text" id="addr" name="address" value="<?php echo $addr; ?>">
                </div>
                <button type="submit" name="submit" class="btn btn--secondary">Update Now</button>
            </form>
        <?php endwhile;
    else: ?>
        <p>User ID not matched.</p>
    <?php endif; ?>
    <a href="./index.php" title="Back to Home" class="text-link">&larr;Back to Home</a>
</div>
<?php include "./footer.php" ?>