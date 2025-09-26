<?php
session_start();
require_once('../auth/conn.php');

// Check if user is logged in and is an owner
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'owner') {
    header("Location: ../login.php");
    exit();
}

// Get all historical appointments
$query = $db->prepare("SELECT * FROM appointment_history ORDER BY u_date DESC, u_time DESC");
$query->execute();
$appointments = $query->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment History - Owner Dashboard</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html, body {
            height: 100%;
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
        }

        .container {
            display: grid;
            height: 100vh;
            grid-template-columns: 0.4fr 1.6fr;
            grid-template-rows: 0.3fr 1.7fr;
            grid-template-areas:
                "navbar header"
                "navbar content";
        }

        .navbar {
            grid-area: navbar;
            background-color: #343a40;
            color: white;
            padding: 20px;
            display: flex;
            flex-direction: column;
        }

        .navbar h3 {
            margin-bottom: 20px;
            color: #ffd700;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px 15px;
            margin: 5px 0;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .navbar a:hover {
            background-color: #495057;
            color: #ffd700;
        }

        .header {
            grid-area: header;
            background-color: #ffffff;
            padding: 20px;
            border-bottom: 1px solid #ccc;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h2 {
            color: #343a40;
        }

        .content {
            grid-area: content;
            padding: 20px;
            overflow-y: auto;
        }

        .appointments-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .appointments-table th,
        .appointments-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #dee2e6;
        }

        .appointments-table th {
            background-color: #343a40;
            color: white;
        }

        .appointments-table tr:hover {
            background-color: #f8f9fa;
        }

        .status {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.9em;
        }

        .status.pending {
            background-color: #ffc107;
            color: #000;
        }

        .status.accepted {
            background-color: #28a745;
            color: white;
        }

        .status.cancelled {
            background-color: #dc3545;
            color: white;
        }

        .archived-date {
            color: #6c757d;
            font-size: 0.9em;
        }

        @media (max-width: 768px) {
            .container {
                grid-template-columns: 1fr;
                grid-template-rows: auto auto auto;
                grid-template-areas:
                    "header"
                    "navbar"
                    "content";
            }

            .navbar {
                padding: 10px;
            }

            .appointments-table {
                display: block;
                overflow-x: auto;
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
            <h2>Appointment History</h2>
        </div>

        <div class="content">
            <table class="appointments-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Breed</th>
                        <th>Service</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Archived Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $appointment): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($appointment['u_fullname']); ?></td>
                        <td><?php echo htmlspecialchars($appointment['u_phone']); ?></td>
                        <td><?php echo htmlspecialchars($appointment['u_breed']); ?></td>
                        <td><?php echo htmlspecialchars($appointment['u_service']); ?></td>
                        <td><?php echo htmlspecialchars($appointment['u_date']); ?></td>
                        <td><?php echo htmlspecialchars($appointment['u_time']); ?></td>
                        <td>
                            <span class="status <?php echo strtolower($appointment['status'] ?? 'pending'); ?>">
                                <?php echo ucfirst($appointment['status'] ?? 'pending'); ?>
                            </span>
                        </td>
                        <td class="archived-date">
                            <?php echo date('M d, Y H:i', strtotime($appointment['archived_date'])); ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html> 