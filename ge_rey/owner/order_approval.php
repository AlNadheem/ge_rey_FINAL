<?php
session_start();
require_once('../auth/conn.php');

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
?>
<!DOCTYPE html>
<html lang="en">
    <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Owner Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            color: #333;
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
            background-color: #343a40;
            color: white;
            padding: 20px;
            position: fixed;
            height: 100vh;
            width: 250px;
            display: flex;
            flex-direction: column;
        }

        .navbar h3 {
            color: #CFC570;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #CFC570;
            font-size: 1.5rem;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 12px 15px;
            margin: 5px 0;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .navbar a i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        .navbar a:hover {
            background-color: #CFC570;
            color: #343a40;
        }

        .navbar a.active {
            background-color: #CFC570;
            color: #343a40;
        }

        .navbar a.logout {
            margin-top: auto;
        }

        .header {
            grid-area: header;
            background-color: #ffffff;
            padding: 15px 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h2 {
            font-size: 1.5rem;
            color: #333;
        }

        .user-info {
            display: flex;
            gap: 20px;
        }

        .user-info i {
            font-size: 1.2rem;
            color: #666;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .user-info i:hover {
            color: #CFC570;
        }

        .content {
            grid-area: content;
            padding: 30px;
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
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card h4 {
            color: #666;
            margin-bottom: 10px;
            font-size: 1rem;
        }

        .stat-card .number {
            font-size: 2em;
            color: #CFC570;
            font-weight: bold;
        }

        .stat-card .icon {
            font-size: 2em;
            color: #CFC570;
            margin-bottom: 10px;
        }

        .recent-appointments {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .recent-appointments h3 {
            margin-bottom: 20px;
            color: #333;
            font-size: 1.3rem;
        }

        .appointment-item {
            padding: 15px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .appointment-item:last-child {
            border-bottom: none;
        }

        .appointment-item h5 {
            color: #333;
            margin-bottom: 5px;
            font-size: 1.1rem;
        }

        .appointment-item p {
            color: #666;
            margin-bottom: 5px;
            font-size: 0.9rem;
        }

        .appointment-item small {
            color: #999;
            font-size: 0.8rem;
        }

        .status-badge {
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-confirmed {
            background-color: #d4edda;
            color: #155724;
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

            .stats-container {
                grid-template-columns: 1fr;
            }

            .header {
                padding: 15px;
            }

            .content {
                padding: 15px;
            }
        }
    </style>
    </head>
    <body>
    <div class="container">
        <div class="navbar">
            <h3>Owner Dashboard</h3>
            <a href="#" class="active"><i class="fas fa-home"></i>Overview</a>
            <a href="appointment_approval.php"><i class="fas fa-calendar-check"></i>Appointment Requests</a>
            <a href="#"><i class="fas fa-shopping-cart"></i>Order Requests</a>
            <a href="#"><i class="fas fa-concierge-bell"></i>Manage Services</a>
            <a href="#"><i class="fas fa-box"></i>Manage Products</a>
            <a href="../logout.php" class="logout"><i class="fas fa-sign-out-alt"></i>Logout</a>
        </div>

        <div class="header">
            <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user']['name']); ?>!</h2>
            <div class="user-info">
                <i class="fas fa-bell"></i>
                <i class="fas fa-cog"></i>
            </div>
        </div>

        <div class="content">
            <div class="stats-container">
                <div class="stat-card">
                    <div class="icon"><i class="fas fa-calendar-check"></i></div>
                    <h4>Today's Appointments</h4>
                    <div class="number">5</div>
                </div>
                <div class="stat-card">
                    <div class="icon"><i class="fas fa-clock"></i></div>
                    <h4>Pending Requests</h4>
                    <div class="number">3</div>
                </div>
                <div class="stat-card">
                    <div class="icon"><i class="fas fa-users"></i></div>
                    <h4>Total Customers</h4>
                    <div class="number">150</div>
                </div>
                <div class="stat-card">
                    <div class="icon"><i class="fas fa-chart-line"></i></div>
                    <h4>Monthly Revenue</h4>
                    <div class="number">₱25,000</div>
                </div>
            </div>

            <div class="recent-appointments">
                <h3>Recent Appointments</h3>
                <div class="appointment-item">
                    <div>
                        <h5>John Doe</h5>
                        <p>Small Breed - Long Coat</p>
                        <small>Today, 2:00 PM</small>
                    </div>
                    <span class="status-badge status-pending">Pending</span>
                </div>
                <div class="appointment-item">
                    <div>
                        <h5>Jane Smith</h5>
                        <p>Medium Breed - Short Coat</p>
                        <small>Today, 3:30 PM</small>
                    </div>
                    <span class="status-badge status-confirmed">Confirmed</span>
                </div>
                <div class="appointment-item">
                    <div>
                        <h5>Mike Johnson</h5>
                        <p>Large Breed - Full Service</p>
                        <small>Tomorrow, 10:00 AM</small>
                    </div>
                    <span class="status-badge status-pending">Pending</span>
                </div>
            </div>
        </div>
    </div>
    </body>
</html>