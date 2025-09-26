<?php
session_start();

// check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit();
}

// check if user is an owner
if ($_SESSION['user']['role'] !== 'owner') {
    header("Location: ../index.php");
    exit();
}

require_once('../auth/conn.php');

// handle order status updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id']) && isset($_POST['status'])) {
    try {
        $db->beginTransaction();

        // fetch the order row
        $stmt = $db->prepare("SELECT * FROM order_product WHERE id = ?");
        $stmt->execute([$_POST['order_id']]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($order) {
            // only copy the order to accepted_orders if the confirm button was clicked
            if ($_POST['status'] === 'confirmed') {
                $insert = $db->prepare("INSERT INTO accepted_orders (id, name, product_name, quantity, total_price, status, order_date) 
                                        VALUES (?, ?, ?, ?, ?, ?, ?)");
                $insert->execute([
                    $order['id'],
                    $order['name'],
                    $order['product_name'],
                    $order['quantity'],
                    $order['total_price'],
                    $order['status'],
                    $order['order_date']
                ]);
            }

            // update the status of the order regardless of which button was clicked
            $update = $db->prepare("UPDATE order_product SET status = ? WHERE id = ?");
            $update->execute([$_POST['status'], $_POST['order_id']]);

            $db->commit();
            header("Location: order_requests.php?success=1");
            exit();
        } else {
            throw new Exception("Order not found.");
        }
    } catch (Exception $e) {
        $db->rollBack();
        $error = "Failed to update order: " . $e->getMessage();
    }
}

// fetch da orders
try {
    $stmt = $db->prepare("
        SELECT op.*, p.p_name as product_name, p.p_price as price,
               COALESCE(op.order_date, CURRENT_TIMESTAMP) as order_date,
               op.quantity * p.p_price as total_price
        FROM order_product op 
        JOIN products p ON op.product_name = p.p_name 
        WHERE op.status IS NULL OR op.status = 'pending'
        ORDER BY op.id DESC
    ");
    $stmt->execute();
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $orders = [];
    $error = "Failed to fetch orders: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Requests - Owner Dashboard</title>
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
        }

        .navbar h3 {
            color: var(--accent-red);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--accent-red);
            font-size: 1.2rem;
            font-weight: 600;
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
        }

        .navbar a i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
            font-size: 1rem;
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

        .orders-container {
            display: grid;
            gap: 20px;
        }

        .order-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            overflow: hidden;
            border: 1px solid var(--border-color);
        }

        .order-header {
            padding: 15px 20px;
            background-color: #f8f9fa;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .order-header h3 {
            color: var(--text-dark);
            margin: 0;
        }

        .order-status {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.9em;
        }

        .status.pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .status.processing {
            background-color: #cce5ff;
            color: #004085;
        }

        .status.completed {
            background-color: #d4edda;
            color: #155724;
        }

        .status.cancelled {
            background-color: #f8d7da;
            color: #721c24;
        }

        .order-details {
            padding: 20px;
        }

        .customer-info {
            margin-bottom: 15px;
        }

        .customer-info p {
            margin: 5px 0;
            color: var(--text-gray);
        }

        .order-items {
            margin: 15px 0;
        }

        .order-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid var(--border-color);
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .item-details {
            flex: 1;
        }

        .item-name {
            color: var(--text-dark);
            font-weight: 500;
        }

        .item-price {
            color: var(--text-gray);
        }

        .order-total {
            margin-top: 15px;
            text-align: right;
            font-weight: bold;
            color: var(--text-dark);
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .btn-accept {
            background-color: #28a745;
            color: white;
        }

        .btn-accept:hover {
            background-color: #218838;
        }

        .btn-cancel {
            background-color: var(--accent-red);
            color: white;
        }

        .btn-cancel:hover {
            background-color: #c82333;
        }

        .btn-complete {
            background-color: var(--accent-red);
            color: var(--text-light);
        }

        .btn-complete:hover {
            background-color: #c82333;
        }

        .btn-primary {
            background-color: var(--accent-red);
            color: var(--text-light);
        }

        .form-control:focus {
            background-color: var(--bg-dark);
            border-color: var(--accent-red);
            color: var(--text-light);
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
        }

        .btn-outline-primary {
            color: var(--accent-red);
            border-color: var(--accent-red);
        }

        .btn-outline-primary:hover {
            background-color: var(--accent-red);
            border-color: var(--accent-red);
            color: var(--text-light);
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

            .order-card {
                margin: 10px 0;
            }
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
            <h2>Order Requests</h2>
        </div>

        <div class="content">
            <div class="orders-container">
                <?php foreach ($orders as $order): ?>
                <div class="order-card">
                    <div class="order-header">
                        <h3>Order #<?php echo $order['id']; ?></h3>
                        <span class="order-status status-<?php echo strtolower($order['status'] ?? 'pending'); ?>">
                            <?php echo ucfirst($order['status'] ?? 'Pending'); ?>
                        </span>
                    </div>
                    <div class="order-details">
                        <div class="customer-info">
                            <p><strong>Customer:</strong> <?php echo htmlspecialchars($order['name']); ?></p>
                            <p><strong>Product:</strong> <?php echo htmlspecialchars($order['product_name']); ?></p>
                            <p><strong>Quantity:</strong> <?php echo $order['quantity']; ?></p>
                            <p><strong>Total:</strong> ₱<?php echo number_format($order['total_price'], 2); ?></p>
                            <p><strong>Order Date:</strong> <?php echo date('M d, Y', strtotime($order['order_date'])); ?></p>
                        </div>
                        <div class="order-items">
                            <?php
                            $stmt = $db->prepare("
                                SELECT p.p_name as product_name, op.quantity, p.p_price as price
                                FROM order_product op
                                JOIN products p ON op.product_name = p.p_name
                                WHERE op.id = ?
                            ");
                            $stmt->execute([$order['id']]);
                            $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
                            ?>
                            <?php foreach ($items as $item): ?>
                            <div class="order-item">
                                <div class="item-details">
                                    <span class="item-name"><?php echo htmlspecialchars($item['product_name']); ?></span>
                                    <span class="item-price">₱<?php echo number_format($item['price'], 2); ?></span>
                                </div>
                                <span class="item-quantity"><?php echo $item['quantity']; ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="order-total">
                            <strong>Total:</strong> ₱<?php echo number_format($order['total_price'], 2); ?>
                        </div>
                        <div class="action-buttons">
                            <?php if (($order['status'] ?? 'pending') === 'pending'): ?>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                <input type="hidden" name="status" value="confirmed">
                                <button type="submit" class="btn btn-accept">Confirm</button>
                            </form>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                <input type="hidden" name="status" value="cancelled">
                                <button type="submit" class="btn btn-cancel">Cancel</button>
                            </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</body>
</html> 