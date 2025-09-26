<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit();
}

// Check if user is an owner
if ($_SESSION['user']['role'] !== 'owner') {
    header("Location: ../index.php");
    exit();
}

require_once('../auth/conn.php');

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        try {
            switch ($_POST['action']) {
                case 'add':
                    $stmt = $db->prepare("INSERT INTO products (name, description, price, stock, image_url) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([
                        $_POST['name'],
                        $_POST['description'],
                        $_POST['price'],
                        $_POST['stock'],
                        $_POST['image_url']
                    ]);
                    break;

                case 'edit':
                    $stmt = $db->prepare("UPDATE products SET name = ?, description = ?, price = ?, stock = ?, image_url = ? WHERE id = ?");
                    $stmt->execute([
                        $_POST['name'],
                        $_POST['description'],
                        $_POST['price'],
                        $_POST['stock'],
                        $_POST['image_url'],
                        $_POST['id']
                    ]);
                    break;

                case 'delete':
                    $stmt = $db->prepare("DELETE FROM products WHERE id = ?");
                    $stmt->execute([$_POST['id']]);
                    break;
            }
            header("Location: manage_products.php?success=1");
            exit();
        } catch (PDOException $e) {
            $error = "Operation failed: " . $e->getMessage();
        }
    }
}

// Fetch products
try {
    $stmt = $db->query("SELECT * FROM products ORDER BY p_name");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $products = [];
    $error = "Failed to fetch products";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - Owner Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --accent-red: #dc3545;
            --bg-dark: #2d2d2d;
            --bg-darker: #252525;
            --bg-content: #f5f5f5;
            --text-light: #ffffff;
            --text-dark: #333333;
            --text-gray: #666666;
            --border-color: #e0e0e0;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: var(--bg-dark);
            color: var(--text-light);
        }

        .container {
            display: grid;
            min-height: 100vh;
            grid-template-columns: 250px 1fr;
            grid-template-rows: 60px 1fr;
            grid-template-areas:
                "navbar header"
                "navbar content";
        }

        .navbar {
            grid-area: navbar;
            background-color: var(--bg-darker);
            color: var(--text-light);
            padding: 20px;
            position: fixed;
            height: 100vh;
            width: 250px;
            display: flex;
            flex-direction: column;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }

        .navbar h3 {
            color: var(--accent-red);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--accent-red);
            font-size: 1.2rem;
            font-weight: 600;
            text-align: center;
        }

        .navbar hr {
            border: none;
            border-top: 1px solid rgba(255,255,255,0.1);
            margin: 10px 0;
        }

        .navbar a {
            color: var(--text-light);
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 12px 15px;
            margin: 5px 0;
            border-radius: 5px;
            transition: all 0.3s ease;
            font-size: 0.95rem;
            background-color: rgba(255,255,255,0.05);
        }

        .navbar a:hover {
            background-color: var(--accent-red);
            color: var(--text-light);
        }

        .navbar a.active {
            background-color: var(--accent-red);
            color: var(--text-light);
            font-weight: 500;
        }

        .header {
            grid-area: header;
            background-color: var(--bg-content);
            padding: 15px 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h2 {
            color: var(--text-dark);
        }

        .content {
            grid-area: content;
            padding: 30px;
            background-color: var(--bg-content);
            color: var(--text-dark);
        }

        .products-container {
            display: grid;
            gap: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .add-product-form {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            border: 1px solid var(--border-color);
        }

        .add-product-form h3 {
            color: var(--text-dark);
            background: var(--bg-light);
            padding: 20px;
            border-radius: 10px;
            box-shadow: var(--shadow);
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: var(--text-dark);
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: var(--bg-light);
            color: var(--text-dark);
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .product-card {
            background: var(--bg-light);
            border-radius: 10px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .product-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .product-info {
            padding: 15px;
        }

        .product-info h3 {
            margin-bottom: 10px;
            color: var(--text-dark);
        }

        .product-price {
            color: #690004;
            font-weight: bold;
            font-size: 1.2rem;
            margin-bottom: 10px;
        }

        .product-stock {
            color: var(--text-dark);
            font-size: 0.9rem;
            margin-bottom: 15px;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .btn-primary {
            background-color: var(--accent-red);
            color: var(--text-light);
        }

        .btn-edit {
            background-color: #17a2b8;
            color: var(--text-light);
        }

        .btn-delete {
            background-color: var(--accent-red);
            color: var(--text-light);
        }

        .btn:hover {
            opacity: 0.9;
        }

        #editModal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
        }

        .modal-content {
            background: white;
            width: 90%;
            max-width: 500px;
            margin: 50px auto;
            padding: 20px;
            border-radius: 10px;
            box-shadow: var(--shadow);
        }

        .modal-header {
            background-color: #690004;
            color: var(--text-light);
            padding: 15px 20px;
            border-radius: 10px 10px 0 0;
            margin: -20px -20px 20px -20px;
        }

        .modal-header h3 {
            margin: 0;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .alert-success {
            background-color: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
        }

        .alert-danger {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
        }

        @media (max-width: 768px) {
            .container {
                grid-template-columns: 1fr;
                grid-template-areas:
                    "header"
                    "content";
            }

            .navbar {
                display: none;
            }

            .content {
                padding: 15px;
            }

            .products-grid {
                grid-template-columns: 1fr;
            }
        }

        .btn-primary:hover {
            background-color: #c82333;
        }

        .btn-edit:hover {
            background-color: #138496;
        }

        .btn-delete:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="navbar">
            <h3>Owner Dashboard</h3>
            <hr>
            <a href="dashboard.php">Overview</a>
            <a href="appointment_approval.php">Appointment Requests</a>
            <a href="order_requests.php">Order Requests</a>
            <a href="acceptedorder.php">Accepted Order</a>
            <a href="manage_services.php">Manage Services</a>
            <a href="manage_products.php">Manage Products</a>
            
            
            <a href="../index.php" style="margin-top: auto;">Go to Website</a>
            <a href="../logout.php" style="margin-top: 10px;">Logout</a>

        </div>

        <div class="header">
            <h2>Manage Products</h2>
        </div>

        <div class="content">
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">Operation completed successfully!</div>
            <?php endif; ?>

            <div class="products-container">
                <div class="add-product-form">
                    <h3>Add New Product</h3>
                    <form method="POST">
                        <input type="hidden" name="action" value="add">
                        <div class="form-group">
                            <label for="name">Product Name</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea id="description" name="description" rows="3" required></textarea>
                        </div>
                        <div class="form-group">
                            <label for="price">Price (₱)</label>
                            <input type="number" id="price" name="price" min="0" step="0.01" required>
                        </div>
                        <div class="form-group">
                            <label for="stock">Stock</label>
                            <input type="number" id="stock" name="stock" min="0" required>
                        </div>
                        <div class="form-group">
                            <label for="image_url">Image Name (e.g., PRODUCT.JPG)</label>
                            <input type="text" id="image_url" name="image_url" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Add Product</button>
                    </form>
                </div>

                <div class="products-grid">
                    <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <img src="../photos/Product/<?php echo htmlspecialchars($product['p_image']); ?>" alt="<?php echo htmlspecialchars($product['p_name']); ?>" class="product-image">
                        <div class="product-info">
                            <h3><?php echo htmlspecialchars($product['p_name']); ?></h3>
                            <div class="product-price">₱<?php echo number_format($product['p_price'], 2); ?></div>
                            <div class="product-stock">Stock: <?php echo $product['p_quantity']; ?></div>
                            <div class="action-buttons">
                                <button class="btn btn-edit" onclick="editProduct(<?php echo htmlspecialchars(json_encode($product)); ?>)">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $product['p_id']; ?>">
                                    <button type="submit" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this product?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Product Modal -->
    <div id="editModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Edit Product</h3>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit_id">
                <div class="form-group">
                    <label for="edit_name">Product Name</label>
                    <input type="text" id="edit_name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="edit_description">Description</label>
                    <textarea id="edit_description" name="description" rows="3" required></textarea>
                </div>
                <div class="form-group">
                    <label for="edit_price">Price (₱)</label>
                    <input type="number" id="edit_price" name="price" min="0" step="0.01" required>
                </div>
                <div class="form-group">
                    <label for="edit_stock">Stock</label>
                    <input type="number" id="edit_stock" name="stock" min="0" required>
                </div>
                <div class="form-group">
                    <label for="edit_image_url">Image Name</label>
                    <input type="text" id="edit_image_url" name="image_url" required>
                </div>
                <div class="action-buttons">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <button type="button" class="btn btn-delete" onclick="closeEditModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function editProduct(product) {
            document.getElementById('edit_id').value = product.p_id;
            document.getElementById('edit_name').value = product.p_name;
            document.getElementById('edit_description').value = product.description;
            document.getElementById('edit_price').value = product.p_price;
            document.getElementById('edit_stock').value = product.p_quantity;
            document.getElementById('edit_image_url').value = product.p_image;
            document.getElementById('editModal').style.display = 'block';
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target == document.getElementById('editModal')) {
                closeEditModal();
            }
        }
    </script>
</body>
</html> 