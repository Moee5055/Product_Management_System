<?php session_start();
// 5. Display products in table (update your existing product list code)
include "../../connection.php";
$sql = "SELECT * FROM products";
$res = mysqli_query($conn, $sql);
$product_count = mysqli_num_rows($res); // Get the number of rows
include "./header.php";
?>

<div class="product_mgmt">
    <?php echo isset($_SESSION['msg']) ? "<p class='msg-box'>" . $_SESSION['msg'] . "</p>" : ''; ?>
    <h1 class="page-title">Product Management</h1>
    <?php if ($res): ?>
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Stock</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <?php if ($product_count > 0): ?>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($res)): ?>
                        <tr>
                            <td>
                                <div class="product-info">
                                    <!-- <?php if (!empty($row['image']) && file_exists($row['image'])): ?>
                                    <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>" class="product-image">
                                <?php else: ?>
                                    <div class="product-image-placeholder">IMG</div>
                                <?php endif; ?> -->
                                    <div class="product-details">
                                        <h3><?php echo htmlspecialchars($row['product_name']); ?></h3>
                                        <div class="product-id">prod<?php echo str_pad($row['product_id'], 3, '0', STR_PAD_LEFT); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo htmlspecialchars($row['category_id']); ?></td>
                            <td><?php echo $row['stock']; ?></td>
                            <td>$<?php echo number_format($row['price'], 2); ?></td>
                            <td>
                                <?php
                                $stock = $row['stock'];
                                if ($stock > 50) {
                                    echo '<span class="status-badge status-in-stock">In Stock</span>';
                                } elseif ($stock > 0) {
                                    echo '<span class="status-badge status-low-stock">Low Stock</span>';
                                } else {
                                    echo '<span class="status-badge status-out-of-stock">Out of Stock</span>';
                                }
                                ?>
                            </td>
                            <td>
                                <a href="./edit.php?product_id=<?php echo $row['product_id']; ?>" class="action-btn edit-btn" title="Edit">
                                    <svg class="action-icon" viewBox="0 0 20 20">
                                        <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"></path>
                                    </svg>
                                </a>
                                <a href="./delete.php?product_id=<?php echo $row['product_id']; ?>" class="action-btn delete-btn" title="Edit">
                                    <svg class="action-icon" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9zM4 5a2 2 0 012-2h8a2 2 0 012 2v6a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"></path>
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            <?php else: ?>
                <tr>
                    <p class="msg-box">No products found.</p>
                </tr>
            <?php endif; ?>
        </table>
    <?php else: ?>
        <p class="msg-box">Error getting Products</p>
    <?php endif; ?>

    <a href="./index.php" class="text-link">&larr; Back to Home</a>
</div>
<?php include "footer.php" ?>
<?php unset($_SESSION["msg"]); ?>