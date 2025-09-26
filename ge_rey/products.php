<?php
session_start();
require_once('auth/conn.php');

// Initialize the quantities if they don't exist in the session

$totalPrice = 0;
$sql = $db->prepare("SELECT * FROM products");
$sql->execute(); // Execute the query

$products = $sql->fetchAll(PDO::FETCH_ASSOC); // Fetch all products as associative arrays

//for($x = 1; $x <= 9; $x++) {
foreach($products as $product) {
    if (!isset($_SESSION['q'.$product['p_id']])) $_SESSION['q'.$product['p_id']] = 0;
}

if (isset($_POST['action'])) {
    $action = $_POST['action'];
    
    // Update the quantities based on the action and product number
    /*for($x = 0; $x <= 9; $x++) {
        if ($action === 'plus'.$x) $_SESSION['q'.$x]++;
        if ($action === 'minus'.$x && $_SESSION['q'.$x] > 0) $_SESSION['q'.$x]--;
    }*/
    foreach($products as $product) {
        if ($action === 'plus'.$product['p_id']) $_SESSION['q'.$product['p_id']]++;
        if ($action === 'minus'.$product['p_id'] && $_SESSION['q'.$product['p_id']] > 0) $_SESSION['q'.$product['p_id']]--;
        $totalPrice = $_SESSION['q'.$product['p_id']]*$product['p_price'];
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Geallian Rey Pet Products</title>
    <link rel="stylesheet" href="css/style.css">
    <!--Icon Libraries-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.5.0/remixicon.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css" integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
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

        body{
            margin: 0;
            padding: 0;
        }

        .navbar {
            background-color: var(--bg-light) !important;
            padding: .5rem;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar .container-fluid {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 0px;
        }

        .navbar-brand {
            color: var(--text-dark) !important;
            font-weight: 600;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .navbar-brand img {
            width: 60px;
            height: 60px;
            object-fit: contain;
        }

        #Newnavbar-brand {
            font-size: 1rem;
            font-weight: 400;
        }

        #Newnavbar-brand span {
            color: #690004;
            font-weight: 650;
            text-transform: uppercase;
        }

        .nav-link {
            color: var(--text-dark) !important;
            font-weight: 400;
            padding: 0 15px !important;
            transition: var(--transition);
            font-size: 0.95rem;
        }

        .nav-link:hover, 
        .nav-link.active {
            color: #690004 !important;
        }

        .dropdown-menu {
            border: 1px solid rgba(105, 0, 4, 0.1);
            border-radius: 8px;
            padding: 5px;
            margin-top: 5px;
        }

        .dropdown-item {
            padding: 6px 12px;
            border-radius: 5px;
            transition: var(--transition);
            color: var(--text-dark);
            font-size: 0.9rem;
            font-weight: 400;
        }

        .dropdown-item:hover {
            background-color: rgba(105, 0, 4, 0.1);
            color: #690004;
        }

        .dropdown-item.active {
            background-color: #690004 !important;
            color: var(--text-light) !important;
        }

        .dropdown-divider {
            margin: 4px 0;
            border-color: rgba(105, 0, 4, 0.1);
        }

        .btn-outline-danger {
            color: #690004 !important;
            border-color: #690004 !important;
            transition: all 0.3s ease;
            padding: 5px 15px;
            font-size: 0.95rem;
            font-weight: 400;
        }

        .btn-outline-danger:hover {
            background-color: #690004 !important;
            color: white !important;
        }

        @media (max-width: 992px) {
            .navbar-collapse {
                background-color: var(--bg-light);
                padding: 15px;
                border-radius: 8px;
                margin-top: 8px;
            }

            .nav-link {
                padding: 8px 0 !important;
            }

            .btn-outline-danger {
                margin: 8px 0;
                width: 100%;
                text-align: center;
            }

            .dropdown-menu {
                border: none;
                padding: 0;
                margin: 0;
            }
        }

        /* Product Section Styles */
        .product-section {
            padding: 80px 20px;
            background-color: var(--bg-gray);
            text-align: center;
        }

        .container__title {
            color: var(--text-dark);
            font-size: 2.5rem;
            margin-bottom: 40px;
            font-weight: 600;
        }

        .card__container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .card__product {
            background: var(--bg-light);
            border-radius: 15px;
            padding: 20px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(105, 0, 4, 0.1);
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .card__product:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(105, 0, 4, 0.1);
        }

        .card__img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .card__name {
            color: var(--text-dark);
            font-size: 1.2rem;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .card__price {
            color: #690004;
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 15px;
            display: block;
        }

        .card__quantity {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-top: 10px;
        }

        .card__quantity span {
            font-size: 1.1rem;
            font-weight: 500;
            color: var(--text-dark);
            min-width: 30px;
        }

        .qty-btn {
            background-color: #690004;
            color: white;
            border: none;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            font-size: 1.2rem;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .qty-btn:hover {
            background-color: #8a0005;
            transform: scale(1.1);
        }

        .qty-btn:disabled {
            background-color: darkgrey;
            cursor: not-allowed;
        }

        .submit__container {
            max-width: 1400px;
            margin: 40px auto;
            text-align: center;
        }

        .submit__button {
            background-color: #690004;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
        }

        .submit__button:hover {
            background-color: #8a0005;
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .card__container {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 20px;
                padding: 0 15px;
            }

            .container__title {
                font-size: 2rem;
                margin-bottom: 30px;
            }

            .card__product {
                padding: 15px;
            }

            .card__img {
                height: 180px;
            }
        }
    </style>
</head>
<body>
   <!--navbar-->
   <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <nav class="navbar bg-body-tertiary">
               <div class="container">
                  <a class="navbar-brand" href="index.php">
                  <img src="./photos/logo.png" alt="Bootstrap" width="60" height="60">
                  </a>
               </div>
            </nav>
            <a class="navbar-brand" id="Newnavbar-brand" href="index.php"><span style="color: #690004; font-weight: 650; text-transform: uppercase;">Geallian Rey</span> Pet Grooming Salon</a>   
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavDropdown">
            <ul class="navbar-nav" id="Newnavbar-nav">
               <li class="nav-item">
                  <a class="nav-link" href="index.php">Home</a>
               </li>
               <li class="nav-item">
               <a class="nav-link" href="index.php#about">About</a>
               </li>
               <li class="nav-item dropdown">
               <a class="nav-link dropdown-toggle active" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                  Offers
               </a>
               <ul class="dropdown-menu">
                 <li><a class="dropdown-item" href="services.php">Services</a></li>
                 <li><hr class="dropdown-divider"></li>
                 <li><a class="dropdown-item active" href="products.php">Products</a></li>
               </ul>
               </li>
               <li class="nav-item">
               <a class="nav-link" href="index.php#gallery">Gallery</a>
               </li>
               <li class="nav-item">
                  <a class="nav-link" href="index.php#contact">Contact</a> 
               </li>
            </ul>
            <?php if (!isset($_SESSION['user'])): ?>
                  <a class="btn btn-outline-danger ms-auto" style="color: #690004; border-color: #690004; transition: all 0.3s ease;" onmouseover="this.style.backgroundColor='#690004'; this.style.color='white';" onmouseout="this.style.backgroundColor='transparent'; this.style.color='#690004';" href="login.php">Login</a>
            <?php else: ?>
                  <div class="dropdown ms-auto">
                     <button class="btn btn-outline-danger dropdown-toggle" style="color: #690004; border-color: #690004; transition: all 0.3s ease;" onmouseover="this.style.backgroundColor='#690004'; this.style.color='white';" onmouseout="this.style.backgroundColor='transparent'; this.style.color='#690004';" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <?php echo htmlspecialchars($_SESSION['user']['name']); ?>
                     </button>
                     <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <?php if ($_SESSION['user']['role'] === 'owner'): ?>
                           <li><a class="dropdown-item" href="owner/dashboard.php">Dashboard</a></li>
                        <?php else: ?>
                           <li><a class="dropdown-item" href="user/dashboard.php">Dashboard</a></li>
                        <?php endif; ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                     </ul>
                  </div>
            <?php endif; ?> 
            </div>
        </div>
   </nav>
<section class="product-section" id="product">
    <h2 class="container__title">Select Your Product</h2>

    <div class="card__container">
        <!-- Product 1 -->
         <?php
    foreach($products as $product) {
        //echo $product["p_image"];
        echo '
        <article>
            <div class="card__product">
                <img src="photos/Product/'.$product["p_image"].'" alt='.$product["p_name"].'class="card__img">
                <div>
                    <h3 class="card__name">'.$product["p_name"].'</h3>
                    <span class="card__price">₱'.$product["p_price"].'</span>
                    <form method="post">
                        <div class="card__quantity">';
                        echo '
                            <button type="submit" name="action" value="minus'.$product["p_id"].'" class="submit__button qty-btn">-</button>
                            <span>'.$_SESSION["q".$product["p_id"]].'</span>
                            <button type="submit" name="action" value="plus'.$product["p_id"].'" class="submit__button qty-btn">+</button>
                        ';
                        echo '</div>
                    </form>
                </div>
            </div>
        </article>
        ';
    }
         ?>
    </div>
</section>
<form method="post" action="submit_order.php"> 
        <div class="submit__container">
        <!-- Total Price: ₱<?php echo $totalPrice; ?> -->
            <br><br>
            <button type="submit" name="ordersub" class="submit__button">Submit Order</button>
            <br><br>
        </div>
    </div>
</form>
<script>
    document.querySelectorAll('.qty-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault(); // Prevent form submission

            const action = this.value;
            const span = this.closest('.card__quantity').querySelector('span');

            fetch('update_quantity.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=' + encodeURIComponent(action)
            })
            .then(response => response.text())
            .then(newQty => {
                span.textContent = newQty;
            })
            .catch(err => console.error('Error updating quantity:', err));
        });
    });
</script>
</body>
</html>