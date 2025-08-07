<?php session_start();

include "../../connection.php";
if (!isset($_GET['product_id'])) {
    header("location: ./list.php");
    $_SESSION['msg'] = "Product id not found.";
}
$product_id = $_GET['product_id'];
$sql = "SELECT product_id, category_id, product_name, description, price, stock, image FROM products WHERE product_id=$product_id";
$res = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - Product Management</title>
    <link rel="stylesheet" href="./public/styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <div class="container">
        <?php if ($res):
            while ($data = mysqli_fetch_assoc($res)):
                $product_id    = isset($data['product_id']) ? $data['product_id'] : '';
                $category_id   = isset($data['category_id']) ? $data['category_id'] : '';
                $product_name  = isset($data['product_name']) ? $data['product_name'] : '';
                $description   = isset($data['description']) ? $data['description'] : '';
                $price         = isset($data['price']) ? $data['price'] : '';
                $stock         = isset($data['stock']) ? $data['stock'] : '';
                $image         = isset($data['image']) ? $data['image'] : '';
        ?>
                <!-- Header -->
                <header class="header">
                    <div class="header-left">
                        <div class="header-text">
                            <h1>Edit Product: <?php echo "$product_name"; ?></h1>
                            <p>Update details for product ID: prod00<?php echo "$product_id"; ?></p>
                        </div>
                    </div>
                </header>

                <!-- Product Information Section -->
                <section class="product-form-section">
                    <div class="section-header">
                        <div class="section-icon">
                            <span class="edit-icon">✏️</span>
                        </div>
                        <div class="section-text">
                            <h2>Product Information</h2>
                            <p>Modify the product details below.</p>
                        </div>
                    </div>

                    <form action="./update.php" method="POST" name="product_form" class="product-form" enctype="multipart/form-data" novalidate>
                        <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="productName">Product Name</label>
                                <input type="text" name="product_name" id="productName" value="<?php echo $product_name; ?>" class="form-input">
                            </div>

                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="price">Price ($)</label>
                                <input type="number" name="product_price" id="price" value="<?php echo $price; ?>" step="0.01" class="form-input">
                            </div>
                            <div class="form-group">
                                <label for="stock">Stock Quantity</label>
                                <input type="number" name="product_stock" id="stock" value="<?php echo $stock; ?>" class="form-input">
                            </div>
                        </div>

                        <div class="form-group full-width">
                            <label for="description">Product Description</label>
                            <textarea id="description" name="product_description" class="form-textarea" rows="4">
                                <?php echo htmlspecialchars(trim($description)); ?>
                            </textarea>
                        </div>

                        <div class="form-group full-width">
                            <label for="productImage">Product Image</label>
                            <div class="image-upload-container">
                                <div class="file-upload">
                                    <input type="file" name="product_image" accept="image/*">
                                </div>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="button" class="btn btn-cancel">
                                <a href="./index.php" style="text-decoration:none; color: white;"> ✕ Cancel </a>
                            </button>
                            <button type="submit" name="submit" class="btn btn-primary">
                                💾 Save Changes
                            </button>
                        </div>
                    </form>
                </section>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</body>

</html>