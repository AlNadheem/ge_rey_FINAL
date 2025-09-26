<?php
session_start();
require_once('../auth/conn.php');

// Check if user is logged in
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'user') {
    header('Location: ../login.php');
    exit();
}

// Handle appointment cancellation
if (isset($_POST['cancel_appointment'])) {
    $appointment_id = $_POST['appointment_id'];
    $sql = $db->prepare("UPDATE registration SET status = 'cancelled' WHERE id = ? AND u_fullname = ? AND status = 'pending'");
    $sql->execute([$appointment_id, $_SESSION['user']['name']]);
}

// Handle order cancellation
if (isset($_POST['cancel_order'])) {
    $order_id = $_POST['order_id'];
    $sql = $db->prepare("UPDATE order_product SET status = 'cancelled' WHERE id = ? AND name = ? AND status = 'pending'");
    $sql->execute([$order_id, $_SESSION['user']['name']]);
}

// Add status filter handling
$appointment_status = isset($_GET['appointment_status']) ? $_GET['appointment_status'] : 'all';
$order_status = isset($_GET['order_status']) ? $_GET['order_status'] : 'all';

// Modify the appointment query to include status filter
$appointment_query = "
    SELECT r.*, s.name as service_name 
    FROM registration r 
    LEFT JOIN services s ON r.u_service = s.name
    WHERE r.u_fullname = ? 
";
if ($appointment_status !== 'all') {
    $appointment_query .= " AND r.status = ?";
}
$appointment_query .= " ORDER BY r.u_date DESC, r.u_time DESC";

$sql = $db->prepare($appointment_query);
if ($appointment_status !== 'all') {
    $sql->execute([$_SESSION['user']['name'], $appointment_status]);
} else {
    $sql->execute([$_SESSION['user']['name']]);
}
$appointments = $sql->fetchAll(PDO::FETCH_ASSOC);

// Modify the order query to include status filter
$order_query = "SELECT * FROM order_product WHERE name = ?";
if ($order_status !== 'all') {
    $order_query .= " AND status = ?";
}
$order_query .= " ORDER BY order_date DESC";

$sql = $db->prepare($order_query);
if ($order_status !== 'all') {
    $sql->execute([$_SESSION['user']['name'], $order_status]);
} else {
    $sql->execute([$_SESSION['user']['name']]);
}
$orders = $sql->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Geallian Rey</title>
    <link rel="stylesheet" href="../css/style.css">
    <!--Icon Libraries-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.5.0/remixicon.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">
    <!--bootstrap css-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!--bootstrap js-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        :root {
            --accent-color: #dc3545;
            --text-dark: #343a40;
            --text-light: #ffffff;
            --bg-light: #ffffff;
            --bg-gray: #f8f9fa;
            --shadow: 0 4px 6px rgba(0,0,0,0.1);
            --transition: all 0.3s ease;
        }

        body {
            margin: 0;
            padding: 0;
            background-color: var(--bg-gray);
        }

        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        .dashboard-header {
            background-color: var(--bg-light);
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: var(--shadow);
        }

        .dashboard-title {
            color: var(--text-dark);
            font-size: 2rem;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .welcome-text {
            color: var(--text-dark);
            font-size: 1.1rem;
            margin-bottom: 0;
        }

        .section-title {
            color: var(--text-dark);
            font-size: 1.5rem;
            margin: 30px 0 20px;
            font-weight: 600;
        }

        .card {
            background: var(--bg-light);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: var(--shadow);
            border: 1px solid rgba(105, 0, 4, 0.1);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid rgba(105, 0, 4, 0.1);
        }

        .card-title {
            color: var(--text-dark);
            font-size: 1.2rem;
            margin: 0;
            font-weight: 600;
        }

        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-accepted {
            background-color: #d4edda;
            color: #155724;
        }

        .status-cancelled {
            background-color: #f8d7da;
            color: #721c24;
        }

        .status-completed {
            background-color: #cce5ff;
            color: #004085;
        }

        .card-details {
            margin-bottom: 15px;
        }

        .detail-item {
            display: flex;
            margin-bottom: 8px;
        }

        .detail-label {
            font-weight: 500;
            color: var(--text-dark);
            width: 120px;
        }

        .detail-value {
            color: var(--text-dark);
        }

        .btn-cancel {
            background-color: #690004;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            font-size: 0.9rem;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-cancel:hover {
            background-color: #8a0005;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: var(--text-dark);
        }

        .empty-state i {
            font-size: 3rem;
            color: #690004;
            margin-bottom: 15px;
        }

        .empty-state p {
            font-size: 1.1rem;
            margin-bottom: 20px;
        }

        .btn-book {
            background-color: #690004;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 5px;
            transition: var(--transition);
            display: inline-block;
        }

        .btn-book:hover {
            background-color: #8a0005;
            color: white;
        }

        @media (max-width: 768px) {
            .dashboard-container {
                padding: 15px;
            }

            .dashboard-title {
                font-size: 1.5rem;
            }

            .card {
                padding: 15px;
            }

            .detail-item {
                flex-direction: column;
            }

            .detail-label {
                width: 100%;
                margin-bottom: 5px;
            }
        }

        .filter-nav {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 8px 16px;
            border: 1px solid #690004;
            border-radius: 20px;
            background: transparent;
            color: #690004;
            cursor: pointer;
            transition: var(--transition);
            font-size: 0.9rem;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: #690004;
            color: white;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .filter-nav {
                gap: 5px;
            }

            .filter-btn {
                padding: 6px 12px;
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="dashboard-header">
            <h1 class="dashboard-title">Dashboard</h1>
            <p class="welcome-text">Welcome back, <?php echo htmlspecialchars($_SESSION['user']['name']); ?>!</p>
        </div>

        <div class="section-header">
            <h2 class="section-title">Appointments</h2>
            <div class="filter-nav">
                <a href="?appointment_status=all<?php echo $order_status !== 'all' ? '&order_status=' . $order_status : ''; ?>" 
                   class="filter-btn <?php echo $appointment_status === 'all' ? 'active' : ''; ?>">
                    All
                </a>
                <a href="?appointment_status=pending<?php echo $order_status !== 'all' ? '&order_status=' . $order_status : ''; ?>" 
                   class="filter-btn <?php echo $appointment_status === 'pending' ? 'active' : ''; ?>">
                    Pending
                </a>
                <a href="?appointment_status=accepted<?php echo $order_status !== 'all' ? '&order_status=' . $order_status : ''; ?>" 
                   class="filter-btn <?php echo $appointment_status === 'accepted' ? 'active' : ''; ?>">
                    Accepted
                </a>
                <a href="?appointment_status=cancelled<?php echo $order_status !== 'all' ? '&order_status=' . $order_status : ''; ?>" 
                   class="filter-btn <?php echo $appointment_status === 'cancelled' ? 'active' : ''; ?>">
                    Cancelled
                </a>
            </div>
        </div>
        <?php if (empty($appointments)): ?>
            <div class="card empty-state">
                <i class="ri-calendar-line"></i>
                <p>You haven't made any appointments yet.</p>
                <a href="../appointment.php" class="btn-book">Book an Appointment</a>
            </div>
        <?php else: ?>
            <?php foreach ($appointments as $appointment): ?>
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"><?php echo htmlspecialchars($appointment['service_name']); ?></h3>
                        <span class="status-badge status-<?php echo strtolower($appointment['status']); ?>">
                            <?php echo ucfirst($appointment['status']); ?>
                        </span>
                    </div>
                    <div class="card-details">
                        <div class="detail-item">
                            <span class="detail-label">Date:</span>
                            <span class="detail-value"><?php echo date('F j, Y', strtotime($appointment['u_date'])); ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Time:</span>
                            <span class="detail-value"><?php echo $appointment['u_time']; ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Service:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($appointment['u_service']); ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Pet Breed:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($appointment['u_breed']); ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Phone:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($appointment['u_phone']); ?></span>
                        </div>
                    </div>
                    <?php if ($appointment['status'] === 'pending'): ?>
                        <form method="post" style="text-align: right;">
                            <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                            <button type="submit" name="cancel_appointment" class="btn-cancel">Cancel Appointment</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <div class="section-header">
            <h2 class="section-title">Orders</h2>
            <div class="filter-nav">
                <a href="?order_status=all<?php echo $appointment_status !== 'all' ? '&appointment_status=' . $appointment_status : ''; ?>" 
                   class="filter-btn <?php echo $order_status === 'all' ? 'active' : ''; ?>">
                    All
                </a>
                <a href="?order_status=pending<?php echo $appointment_status !== 'all' ? '&appointment_status=' . $appointment_status : ''; ?>" 
                   class="filter-btn <?php echo $order_status === 'pending' ? 'active' : ''; ?>">
                    Pending
                </a>
                <a href="?order_status=accepted<?php echo $appointment_status !== 'all' ? '&appointment_status=' . $appointment_status : ''; ?>" 
                   class="filter-btn <?php echo $order_status === 'accepted' ? 'active' : ''; ?>">
                    Accepted
                </a>
                <a href="?order_status=cancelled<?php echo $appointment_status !== 'all' ? '&appointment_status=' . $appointment_status : ''; ?>" 
                   class="filter-btn <?php echo $order_status === 'cancelled' ? 'active' : ''; ?>">
                    Cancelled
                </a>
            </div>
        </div>
        <?php if (empty($orders)): ?>
            <div class="card empty-state">
                <i class="ri-shopping-cart-line"></i>
                <p>You haven't placed any orders yet.</p>
                <a href="../products.php" class="btn-book">Shop Products</a>
            </div>
        <?php else: ?>
            <?php foreach ($orders as $order): ?>
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Order #<?php echo $order['id']; ?></h3>
                        <span class="status-badge status-<?php echo strtolower($order['status']); ?>">
                            <?php echo ucfirst($order['status']); ?>
                        </span>
                    </div>
                    <div class="card-details">
                        <div class="detail-item">
                            <span class="detail-label">Date:</span>
                            <span class="detail-value"><?php echo date('F j, Y', strtotime($order['order_date'])); ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Product:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($order['product_name']); ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Quantity:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($order['quantity']); ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Total:</span>
                            <span class="detail-value">₱<?php echo number_format($order['total_price'], 2); ?></span>
                        </div>
                    </div>
                    <?php if ($order['status'] === 'pending'): ?>
                        <form method="post" style="text-align: right;">
                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                            <button type="submit" name="cancel_order" class="btn-cancel">Cancel Order</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>
