<?php session_start();

include "../../connection.php";
$sql = "SELECT * FROM users";
$res = mysqli_query($conn, $sql);
include "./header.php";
?>

<div class="customer_mgmt">
    <?php echo isset($_SESSION['msg']) ? "<p class='msg-box'>" . $_SESSION['msg'] . "</p>" : '';  ?>
    <h1 class="page-title">Admin Users List</h1>
    <!-- <a href="./logout.php" title="Logout" class="btn btn--secondary">Logout</a> -->
    <?php if ($res): ?>
        <table border="1" cellspacing="0" cellpadding="6">
            <thead>
                <tr>
                    <th>S.N.</th>
                    <th>Fullname</th>
                    <th>E-Mail</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1;
                while ($row = mysqli_fetch_assoc($res)): ?>
                    <tr>
                        <td><?php echo $i; ?>. </td>
                        <td><?php echo $row['user_name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td>
                            <a href="./edit.php?user_id=<?php echo $row['user_id']; ?>" title="Edit">Edit</a>
                            <a href="./delete.php?user_id=<?php echo $row['user_id']; ?>" title="Delete">Delete</a>
                        </td>
                    </tr>
                <?php $i++;
                endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="msg-box">Oops! data not found.</p>
    <?php endif; ?>

    <a href="./index.php" title="Back to Home" class="text-link">&larr;Back to Home</a>
</div>

<?php unset($_SESSION["msg"]) ?>