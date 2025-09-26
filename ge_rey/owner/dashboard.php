<?php
session_start();
require_once('../auth/conn.php');

// Check if user is logged in and is an owner
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'owner') {
    header("Location: ../login.php");
    exit();
}

// Get appointment statistics
$appointmentsQuery = $db->prepare("SELECT COUNT(*) as total FROM registration");
$appointmentsQuery->execute();
$appointmentsCount = $appointmentsQuery->fetch(PDO::FETCH_ASSOC)['total'];

// Get historical appointments count
$historyQuery = $db->prepare("SELECT COUNT(*) as total FROM appointment_history");
$historyQuery->execute();
$historyCount = $historyQuery->fetch(PDO::FETCH_ASSOC)['total'];

// Get pending orders count
$ordersQuery = $db->prepare("SELECT COUNT(*) as total FROM order_product");
$ordersQuery->execute();
$ordersCount = $ordersQuery->fetch(PDO::FETCH_ASSOC)['total'];
?>
<!DOCTYPE html>
<html lang="en">
    <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Owner Dashboard</title>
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

        .header .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .header .logout-btn {
            padding: 8px 15px;
            background-color: var(--accent-red);
            color: var(--text-light);
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.3s;
        }

        .header .logout-btn:hover {
            background-color: #c82333;
        }

        .content {
            grid-area: content;
            padding: 30px;
            background-color: var(--bg-content);
            color: var(--text-dark);
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border: 1px solid var(--border-color);
        }

        .stat-card h3 {
            color: var(--text-dark);
            margin-bottom: 10px;
        }

        .stat-card .number {
            font-size: 2em;
            color: var(--accent-red);
            font-weight: bold;
        }

        .stat-card .action-btn {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 15px;
            background-color: var(--accent-red);
            color: var(--text-light);
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .stat-card .action-btn:hover {
            background-color: #c82333;
        }

        .recent-activity {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border: 1px solid var(--border-color);
        }

        .recent-activity h3 {
            color: var(--text-dark);
            margin-bottom: 20px;
        }

        .activity-list {
            list-style: none;
        }

        .activity-item {
            padding: 15px 0;
            border-bottom: 1px solid var(--border-color);
            color: var(--text-dark);
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-time {
            color: var(--text-gray);
            font-size: 0.9em;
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
            <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user']['name']); ?>!</h2>
            <div class="user-info">
                <a href="../logout.php" class="logout-btn">Logout</a>
            </div>
        </div>

        <div class="content">
            <div class="stats-container">
                <div class="stat-card">
                    <h3>Current Appointments</h3>
                    <div class="number"><?php echo $appointmentsCount; ?></div>
                    <a href="appointment_approval.php" class="action-btn">View Appointments</a>
                </div>
                
                <div class="stat-card">
                    <h3>Historical Appointments</h3>
                    <div class="number"><?php echo $historyCount; ?></div>
                    <a href="appointment_history.php" class="action-btn">View History</a>
                </div>
                
                <div class="stat-card">
                    <h3>Total Orders</h3>
                    <div class="number"><?php echo $ordersCount; ?></div>
                    <a href="order_requests.php" class="action-btn">View Orders</a>
                </div>
            </div>
        </div>
    </div>
    </body>
</html>
