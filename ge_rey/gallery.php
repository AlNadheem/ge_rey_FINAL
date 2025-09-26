<?php
   session_start();
   require_once('auth/conn.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery - Geallian Rey Pet Grooming Salon</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/pet.css">
    <!--Icon Libraries-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.5.0/remixicon.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!--bootstrap css-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .gallery-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            padding: 20px 0;
        }
        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            aspect-ratio: 1;
            cursor: pointer;
        }
        .gallery-item:hover {
            transform: scale(1.02);
        }
        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .gallery-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .gallery-header h1 {
            color: #690004;
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        .gallery-header p {
            color: #666;
            font-size: 1.1rem;
        }
        .back-button {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #690004;
            color: white;
            padding: 15px 25px;
            border-radius: 50px;
            text-decoration: none;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
            z-index: 1000;
        }
        .back-button:hover {
            background: #8a0005;
            color: white;
            transform: translateY(-2px);
        }
        /* Modal Styles */
        .modal-content {
            background-color: white;
            border: none;
            border-radius: 0;
        }
        .modal-body {
            padding: 0;
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-bottom: 20px;
        }
        .modal-body img {
            width: 100%;
            height: auto;
            max-height: 70vh;
            object-fit: contain;
            border-radius: 0;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .modal-title {
            color: #690004;
            font-weight: 600;
            font-size: 1.2rem;
            text-align: left;
            margin-bottom: 0;
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
        }
        .modal-header {
            background-color: white;
            border-bottom: none;
            padding: 0;
            position: relative;
        }
        .modal-footer {
            background-color: white;
            border-top: none;
            padding: 0;
        }
        .btn-close {
            position: absolute;
            right: 15px;
            top: 15px;
            background-color: white;
            border: 2px solid #690004;
            opacity: 1;
            width: 30px;
            height: 30px;
            padding: 0;
            margin: 0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }
        .btn-close:hover {
            background-color: #690004;
        }
        .btn-close::before {
            content: '×';
            color: #690004;
            font-size: 24px;
            line-height: 1;
            transition: color 0.3s ease;
        }
        .btn-close:hover::before {
            color: white;
        }
        .image-description {
            background-color: white;
            padding: 15px 20px;
            text-align: left;
            width: 100%;
            border-top: 1px solid #eee;
        }
        .image-description p {
            margin: 0;
            color: #333;
            font-size: 1rem;
            line-height: 1.5;
        }
        .btn-outline-danger {
            color: #690004 !important;
            border-color: #690004 !important;
            transition: all 0.3s ease;
            padding: 5px 15px;
            font-size: 0.95rem;
            font-weight: 400;
        }

        .btn-outline-danger:hover,
        .btn-outline-danger:focus,
        .btn-outline-danger:active,
        .btn-outline-danger.show,
        .btn-outline-danger:not(:disabled):not(.disabled):active,
        .btn-outline-danger:not(:disabled):not(.disabled).active,
        .show > .btn-outline-danger.dropdown-toggle {
            background-color: #690004 !important;
            color: white !important;
            border-color: #690004 !important;
            box-shadow: none !important;
        }

        .btn-outline-danger:focus,
        .btn-outline-danger.focus {
            box-shadow: none !important;
            outline: none !important;
        }

        .btn-outline-danger:not(:disabled):not(.disabled):active:focus,
        .btn-outline-danger:not(:disabled):not(.disabled).active:focus,
        .show > .btn-outline-danger.dropdown-toggle:focus {
            box-shadow: none !important;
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
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Offers
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="services.php">Services</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="products.php">Products</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="gallery.php">Gallery</a>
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

    <div class="gallery-container">
        <div class="gallery-header">
            <h1>Our Gallery</h1>
            <p>Explore our collection of happy pets and their transformations</p>
        </div>
        
        <div class="gallery-grid">
            <?php
            // Array of gallery items with their details
            $gallery_items = [
                ['src' => 'photos/Pet/1.jpg', 'title' => 'Luna & Max', 'description' => '✨ Fresh cut and pampering session! These two are always the cutest after their spa day 🐾 #PetGrooming #HappyPets'],
                ['src' => 'photos/Pet/2.jpg', 'title' => 'Bella & Charlie', 'description' => '🌟 Our regular customers looking extra fabulous today! Their energy is always contagious 🐕 #PetLove #GroomingDay'],
                ['src' => 'photos/Pet/3.jpg', 'title' => 'Cooper & Daisy', 'description' => '💫 New haircut, new attitude! These two are ready to strut their stuff 🐩 #StylishPets #GroomingGoals'],
                ['src' => 'photos/Pet/4.jpg', 'title' => 'Milo & Lucy', 'description' => '✨ Clean, fresh, and smelling amazing! The perfect spa day for these cuties 🐾 #PetCare #FreshLook'],
                ['src' => 'photos/Pet/5.jpg', 'title' => 'Rocky & Lily', 'description' => '🌟 Best friends getting their glow-up together! Always a pleasure to groom these sweethearts 🐕 #PetFriends #GroomingTime'],
                ['src' => 'photos/Pet/6.jpg', 'title' => 'Bailey & Zoe', 'description' => '💫 Another successful transformation! These two are always a joy to work with 🐩 #PetGrooming #HappyCustomers'],
                // Add more gallery items here
            ];

            foreach ($gallery_items as $index => $item) {
                echo '<div class="gallery-item" data-bs-toggle="modal" data-bs-target="#imageModal' . $index . '">';
                echo '<img src="' . $item['src'] . '" alt="' . $item['title'] . '">';
                echo '</div>';

                // Modal for each image
                echo '<div class="modal fade" id="imageModal' . $index . '" tabindex="-1" aria-labelledby="imageModalLabel' . $index . '" aria-hidden="true">';
                echo '<div class="modal-dialog modal-dialog-centered modal-lg">';
                echo '<div class="modal-content">';
                echo '<div class="modal-header">';
                echo '<h5 class="modal-title" id="imageModalLabel' . $index . '">' . $item['title'] . '</h5>';
                echo '</div>';
                echo '<div class="modal-body">';
                echo '<div class="image-description">';
                echo '<p>' . $item['description'] . '</p>';
                echo '</div>';
                echo '<img src="' . $item['src'] . '" alt="' . $item['title'] . '">';
                echo '</div>';
                echo '</div>';
                echo '</div>';
                echo '</div>';
            }
            ?>
        </div>
    </div>

    <a href="index.php" class="back-button">
        <i class="ri-arrow-left-line"></i> Back to Home
    </a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 