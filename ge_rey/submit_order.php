<?php
session_start();

if (isset($_SESSION['user'])) {
    $guestname = $_SESSION['user']['name'];
    $host = 'localhost';
    $user = 'root';
    $password = '';
    $database = 'geallian_rey';

    $conn = new mysqli($host, $user, $password, $database);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ordersub'])) {
        $customer_name = $guestname;

        /*$sql = $db->prepare("SELECT * FROM products");
        $sql->execute(); // Execute the query
        $productsDB = $sql->fetchAll(PDO::FETCH_ASSOC); // Fetch all products as associative arrays
            $products = [
                foreach($productsDB as $product) {
                $product['p_name'] => ['session_key' => 'q'.$product['p_id'], 'price' => $product['p_price']]
                };
            ];
        */
        $products = [
            'COATSHINE' => ['session_key' => 'q1', 'price' => 180],
            'LC-VIT' => ['session_key' => 'q2', 'price' => 160],
            'LC-VIT PLUS' => ['session_key' => 'q3', 'price' => 140],
            'TEAR STAIN REMOVER' => ['session_key' => 'q4', 'price' => 139],
            'EYE CARE' => ['session_key' => 'q5', 'price' => 139],
            'EAR CARE' => ['session_key' => 'q6', 'price' => 139],
            'EAR MITE' => ['session_key' => 'q7', 'price' => 169],
            'DOG FOOD' => ['session_key' => 'q8', 'price' => 190],
            'CAT FOOD' => ['session_key' => 'q9', 'price' => 140],
        ];

        $stmt = $conn->prepare("INSERT INTO order_product (name, product_name, quantity, total_price) VALUES (?, ?, ?, ?)");
        $orderPlaced = false;

        foreach ($products as $product_name => $details) {
            $quantity = isset($_SESSION[$details['session_key']]) ? (int)$_SESSION[$details['session_key']] : 0;

            if ($quantity > 0) {
                $total = $quantity * $details['price'];
                $stmt->bind_param("ssid", $customer_name, $product_name, $quantity, $total);
                $stmt->execute();
                $orderPlaced = true;
            }
        }

        $stmt->close();
        $conn->close();

        if ($orderPlaced) {
            // Clear cart items only
            foreach ($_SESSION as $key => $value) {
                if (preg_match('/^q[1-9]$/', $key)) {
                    $_SESSION[$key] = 0;
                }
            }

            echo "<script>alert('Order submitted successfully!');
            window.location.href = 'index.php';
            </script>";
        } else {
            echo "<script>alert('Please select at least one product before submitting.');
            window.location.href = 'products.php';
            </script>";
        }
    } else {
        echo "<script>alert('Invalid access.');
        window.location.href = 'products.php';
        </script>";
    }
} else {
    echo "<script>alert('You need to login to order.');
    window.location.href = 'login.php';
    </script>";
}
?>
