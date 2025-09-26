<?php
session_start();
require_once('../auth/conn.php');

// Check if user is logged in and is an owner
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'owner') {
    header("Location: ../login.php");
    exit();
}

// Handle appointment actions
if (isset($_POST['action']) && isset($_POST['appointment_id'])) {
    $appointment_id = $_POST['appointment_id'];
    $action = $_POST['action'];
    
    try {
        $db->beginTransaction();
        
        if ($action === 'accept') {
            $stmt = $db->prepare("UPDATE registration SET status = 'accepted' WHERE id = ?");
            $stmt->execute([$appointment_id]);
        } elseif ($action === 'cancel') {
            $stmt = $db->prepare("UPDATE registration SET status = 'cancelled' WHERE id = ?");
            $stmt->execute([$appointment_id]);
        } elseif ($action === 'clear') {
            
            $stmt = $db->prepare("
                INSERT INTO appointment_history 
                SELECT *, CURRENT_TIMESTAMP as archived_date 
                FROM registration 
                WHERE id = ?
            ");
            $stmt->execute([$appointment_id]);
            
            // Then delete from registration
            $stmt = $db->prepare("DELETE FROM registration WHERE id = ?");
            $stmt->execute([$appointment_id]);
        }
        
        $db->commit();
        header("Location: appointment_approval.php?success=1");
        exit();
    } catch (PDOException $e) {
        $db->rollBack();
        $error = "Failed to process appointment: " . $e->getMessage();
    }
}

// Get all appointments
$query = $db->prepare("SELECT * FROM registration ORDER BY u_date, u_time");
$query->execute();
$appointments = $query->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Requests</title>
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

        html, body {
            height: 100%;
            font-family: Arial, sans-serif;
            background-color: var(--bg-dark);
            color: var(--text-light);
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
            padding: 20px;
            border-bottom: 1px solid var(--border-color);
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
            background-color: #dc3545;
            color: white;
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
            padding: 20px;
            background-color: var(--bg-content);
            color: var(--text-dark);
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
            border-bottom: 1px solid var(--border-color);
            color: var(--text-dark);
        }

        .appointments-table th {
            background-color: #f8f9fa;
            color: var(--text-dark);
            font-weight: 600;
        }

        .appointments-table tr:hover {
            background-color: #f8f9fa;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .accept-btn,
        .cancel-btn,
        .clear-btn {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            color: white;
            transition: background-color 0.3s;
        }

        .accept-btn {
            background-color: #28a745;
        }

        .accept-btn:hover {
            background-color: #218838;
        }

        .accept-btn:disabled {
            background-color: darkgrey;
            cursor: not-allowed;
        }

        .cancel-btn {
            background-color: #dc3545;
        }

        .cancel-btn:hover {
            background-color: #c82333;
        }

        .cancel-btn:disabled {
            background-color: darkgrey;
            cursor: not-allowed;
        }


        .clear-btn {
            background-color: #6c757d;
        }

        .clear-btn:hover {
            background-color: #5a6268;
        }

        .status {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.9em;
        }

        .status.pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .status.accepted {
            background-color: #d4edda;
            color: #155724;
        }

        .status.cancelled {
            background-color: #f8d7da;
            color: #721c24;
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
            <h2>Appointment Requests</h2>
            <div class="user-info">
                <a href="../logout.php" class="logout-btn">Logout</a>
            </div>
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
                        <th>Actions</th>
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
                        <td class="action-buttons">
                            <form method="POST" style="display: inline;" onsubmit="return confirmAction(event)">
                                <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                                <input type="hidden" name="action" value="accept">
                                <button type="submit" class="accept-btn" <?php echo ($appointment['status'] ===  'accepted') ? 'disabled' : ''; ?>>Accept</button>
                            </form>
                            <form method="POST" style="display: inline;" onsubmit="return confirmAction(event)">
                                <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                                <input type="hidden" name="action" value="cancel">
                                <button type="submit" class="cancel-btn" <?php echo ($appointment['status'] ===  'cancelled') ? 'disabled' : ''; ?>>Cancel</button>
                            </form>

                            
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

<script>
    function confirmAction(event) {
        var action = event.target.querySelector('input[name="action"]').value;
        var confirmationMessage = "";

        if (action === 'accept') {
            confirmationMessage = "Are you sure you want to accept this appointment?";
        } else if (action === 'cancel') {
            confirmationMessage = "Are you sure you want to cancel this appointment?";
        }

        if (confirmationMessage && !confirm(confirmationMessage)) {
            event.preventDefault();
            return false;
        }
        return true;
    }
</script>

</body>
</html>
