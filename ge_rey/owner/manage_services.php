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
                    $stmt = $db->prepare("INSERT INTO services (name, description, price) VALUES (?, ?, ?)");
                    $stmt->execute([
                        $_POST['name'],
                        $_POST['description'],
                        $_POST['price']
                    ]);
                    break;

                case 'edit':
                    $stmt = $db->prepare("UPDATE services SET name = ?, description = ?, price = ? WHERE id = ?");
                    $stmt->execute([
                        $_POST['name'],
                        $_POST['description'],
                        $_POST['price'],
                        $_POST['id']
                    ]);
                    break;

                case 'delete':
                    $stmt = $db->prepare("DELETE FROM services WHERE id = ?");
                    $stmt->execute([$_POST['id']]);
                    break;
            }
            header("Location: manage_services.php?success=1");
            exit();
        } catch (PDOException $e) {
            $error = "Operation failed: " . $e->getMessage();
        }
    }
}

// Fetch services
try {
    $stmt = $db->query("SELECT * FROM services ORDER BY name");
    $services = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $services = [];
    $error = "Failed to fetch services";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Services - Owner Dashboard</title>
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

        .navbar a i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
            font-size: 1rem;
        }

        .navbar a:hover {
            background-color: var(--accent-red);
            color: var(--text-light);
            transform: translateX(5px);
        }

        .navbar a.active {
            background-color: var(--accent-red);
            color: var(--text-light);
            font-weight: 500;
            box-shadow: 0 2px 5px rgba(220, 53, 69, 0.3);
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

        .services-container {
            display: grid;
            gap: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .add-service-form {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            border: 1px solid var(--border-color);
        }

        .add-service-form h3 {
            color: var(--text-dark);
            margin-bottom: 20px;
            font-size: 1.3rem;
            border-bottom: 2px solid var(--accent-red);
            padding-bottom: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--text-dark);
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            background-color: white;
            color: var(--text-dark);
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: var(--accent-red);
            box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.1);
            outline: none;
        }

        .services-table {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            overflow: hidden;
            border: 1px solid var(--border-color);
        }

        .services-table table {
            width: 100%;
            border-collapse: collapse;
        }

        .services-table th,
        .services-table td {
            padding: 15px 20px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
            color: var(--text-dark);
        }

        .services-table th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: var(--text-dark);
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
        }

        .services-table tr:hover {
            background-color: #f8f9fa;
        }

        .services-table td {
            vertical-align: middle;
        }

        .services-table .description {
            max-width: 300px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .btn-primary {
            background-color: var(--accent-red);
            color: var(--text-light);
        }

        .btn-primary:hover {
            background-color: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 2px 5px rgba(220, 53, 69, 0.3);
        }

        .btn-edit {
            background-color: #17a2b8;
            color: white;
        }

        .btn-edit:hover {
            background-color: #138496;
            transform: translateY(-2px);
            box-shadow: 0 2px 5px rgba(23, 162, 184, 0.3);
        }

        .btn-delete {
            background-color: #dc3545;
            color: white;
        }

        .btn-delete:hover {
            background-color: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 2px 5px rgba(220, 53, 69, 0.3);
        }

        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .action-buttons .btn {
            padding: 8px 12px;
        }

        .action-buttons .btn i {
            font-size: 0.9rem;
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

            .services-table {
                display: block;
                overflow-x: auto;
            }

            .services-table .description {
                max-width: 200px;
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
            <h2>Manage Services</h2>
        </div>

        <div class="content">
            <div class="services-container">
                <div class="add-service-form">
                    <h3>Add New Service</h3>
                    <form method="POST">
                        <input type="hidden" name="action" value="add">
                        <div class="form-group">
                            <label for="name">Service Name</label>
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
                        <button type="submit" class="btn btn-primary">Add Service</button>
                    </form>
                </div>

                <div class="services-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Service Name</th>
                                <th>Description</th>
                                <th>Price</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($services as $service): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($service['name']); ?></td>
                                <td><?php echo htmlspecialchars($service['description']); ?></td>
                                <td>₱<?php echo number_format($service['price'], 2); ?></td>
                                <td class="action-buttons">
                                    <button class="btn btn-edit" onclick="editService(<?php echo htmlspecialchars(json_encode($service)); ?>)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $service['id']; ?>">
                                        <button type="submit" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this service?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Service Modal -->
    <div id="editModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
        <div style="background: white; width: 90%; max-width: 500px; margin: 50px auto; padding: 20px; border-radius: 10px;">
            <h3>Edit Service</h3>
            <form method="POST">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit_id">
                <div class="form-group">
                    <label for="edit_name">Service Name</label>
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
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <button type="button" class="btn btn-delete" onclick="closeEditModal()">Cancel</button>
            </form>
        </div>
    </div>

    <script>
        function editService(service) {
            document.getElementById('edit_id').value = service.id;
            document.getElementById('edit_name').value = service.name;
            document.getElementById('edit_description').value = service.description;
            document.getElementById('edit_price').value = service.price;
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