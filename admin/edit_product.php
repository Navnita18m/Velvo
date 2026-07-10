<?php

require_once '../includes/db.php';
require_once '../includes/functions.php';

requireAdminLogin();

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    setFlash('error', 'Invalid product selection.');
    redirect('view_products.php');
}


$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    setFlash('error', 'Product not found.');
    redirect('view_products.php');
}

$errors = [];
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);
    $description = sanitize($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $discount = (int)($_POST['discount'] ?? 0);
    $stock = (int)($_POST['stock'] ?? 0);
    $image_url = sanitize($_POST['image_url'] ?? '');
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;

    if (empty($name)) $errors[] = 'Product name is required.';
    if (!$category_id) $errors[] = 'Please select a category.';
    if ($price <= 0) $errors[] = 'Price must be greater than 0.';
    if ($discount < 0 || $discount > 100) $errors[] = 'Discount must be between 0 and 100.';
    if ($stock < 0) $errors[] = 'Stock cannot be negative.';

    $imagePath = $product['image']; // Default to old image
    
    
    if (!empty($image_url) && $image_url !== $product['image']) {
        $imagePath = $image_url;
    }

    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['product_image']['tmp_name'];
        $fileName = $_FILES['product_image']['name'];
        $fileSize = $_FILES['product_image']['size'];
        $fileType = $_FILES['product_image']['type'];
        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));

        $allowedfileExtensions = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array($fileExtension, $allowedfileExtensions)) {
            $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
            $uploadFileDir = '../image/';
            
            // Create directory if not exists
            if (!is_dir($uploadFileDir)) {
                mkdir($uploadFileDir, 0755, true);
            }
            
            $dest_path = $uploadFileDir . $newFileName;
            if (move_uploaded_file($fileTmpPath, $dest_path)) {
                $imagePath = $newFileName;
            } else {
                $errors[] = 'There was an error moving the uploaded file.';
            }
        } else {
            $errors[] = 'Upload failed. Allowed file types: ' . implode(',', $allowedfileExtensions);
        }
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare(
                "UPDATE products 
                 SET name = ?, category_id = ?, description = ?, price = ?, discount = ?, stock = ?, image = ?, is_featured = ?
                 WHERE id = ?"
            );
            $stmt->execute([
                $name,
                $category_id,
                $description,
                $price,
                $discount,
                $stock,
                $imagePath,
                $is_featured,
                $id
            ]);
            setFlash('success', '📦 Product updated successfully!');
            redirect('view_products.php');
        } catch (Exception $e) {
            $errors[] = 'Database error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Edit Product | Velvo Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&amp;family=Playfair+Display:wght@600;700&amp;display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="../css/style.css"/>
</head>
<body class="admin-body">
<?php include 'admin_sidebar.php'; ?>

<div class="admin-main">
    <div class="admin-topbar">
        <div style="display:flex;align-items:center;gap:12px;">
            <button class="hamburger" id="sidebarToggle" style="display:flex;"><span></span><span></span><span></span></button>
            <div class="admin-topbar-title">Edit Product</div>
        </div>
        <div class="admin-topbar-right">
            <a href="view_products.php" class="btn btn-ghost btn-sm">Cancel</a>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>

    <div class="admin-content">
        <?php showFlash(); ?>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <ul style="list-style:none;padding:0;margin:0;">
                    <?php foreach ($errors as $err): ?>
                        <li>❌ <?= htmlspecialchars($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="form-card fade-in" style="max-width:800px; margin:0 auto;">
            <form method="POST" enctype="multipart/form-data" data-validate>
                <div class="form-group">
                    <label class="form-label" for="name">Product Name <span class="req">*</span></label>
                    <input type="text" id="name" name="name" class="form-control"
                           value="<?= htmlspecialchars($product['name']) ?>" required placeholder="Enter product name"/>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="category_id">Category <span class="req">*</span></label>
                        <select id="category_id" name="category_id" class="form-control" required>
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= $product['category_id'] == $cat['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="stock">Stock Quantity <span class="req">*</span></label>
                        <input type="number" id="stock" name="stock" class="form-control"
                               value="<?= htmlspecialchars($product['stock']) ?>" required min="0"/>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="price">Price (₹) <span class="req">*</span></label>
                        <input type="number" step="0.01" id="price" name="price" class="form-control"
                               value="<?= htmlspecialchars($product['price']) ?>" required placeholder="0.00" min="0.01"/>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="discount">Discount (%)</label>
                        <input type="number" id="discount" name="discount" class="form-control"
                               value="<?= htmlspecialchars($product['discount']) ?>" min="0" max="100"/>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="description">Description</label>
                    <textarea id="description" name="description" class="form-control" placeholder="Enter detailed product description"><?= htmlspecialchars($product['description']) ?></textarea>
                </div>

                <div class="form-card" style="padding: 20px; background: var(--bg); border: 1px dashed var(--border); margin-bottom: 20px;">
                    <h3 style="font-size: .9rem; font-weight: 700; margin-bottom: 12px;">Product Image</h3>
                    
                    <div style="display:flex; gap:16px; align-items:center; margin-bottom:16px;">
                        <img src="<?= getProductImageAdmin($product['image']) ?>" style="width:80px; height:80px; object-fit:cover; border-radius:8px; border:1px solid var(--border);" alt="Current Image"/>
                        <div>
                            <div style="font-size:.8rem; font-weight:600;">Current Product Image</div>
                            <div style="font-size:.72rem; color:var(--subtext); max-width:400px; word-break:break-all;"><?= htmlspecialchars($product['image']) ?></div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="image_url">New Image URL (optional)</label>
                        <input type="url" id="image_url" name="image_url" class="form-control"
                               value="<?= strpos($product['image'], 'http') === 0 ? htmlspecialchars($product['image']) : '' ?>" placeholder="https://images.unsplash.com/..."/>
                    </div>

                    <div class="divider"><span>OR UPLOAD A NEW LOCAL FILE</span></div>

                    <div class="form-group">
                        <label class="form-label" for="product_image">Select New Image File</label>
                        <input type="file" id="product_image" name="product_image" class="form-control" accept="image/*"/>
                        <span class="form-hint">Accepted formats: JPG, JPEG, PNG, WEBP. Leave empty to keep current image.</span>
                    </div>
                </div>

                <div class="form-group">
                    <label class="filter-option" style="font-weight:600;font-size:.9rem;">
                        <input type="checkbox" name="is_featured" value="1" <?= $product['is_featured'] ? 'checked' : '' ?>/>
                        Show in Featured Products Section on Home Page
                    </label>
                </div>

                <div style="display:flex;gap:12px;margin-top:24px;">
                    <button type="submit" class="btn btn-primary" style="flex:1;">Update Product</button>
                    <a href="view_products.php" class="btn btn-ghost" style="flex:1;text-align:center;">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="../js/script.js"></script>
</body>
</html>
