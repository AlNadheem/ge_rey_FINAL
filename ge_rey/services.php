<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Geallian Rey Pet Services</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/appointment.css">
    <!--Icon Libraries-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.5.0/remixicon.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css" integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!--bootstrap css-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!--bootstrap js-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        :root {
            --accent-color: #690004;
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

        .btn-outline-danger:hover,
        .btn-outline-danger:focus,
        .btn-outline-danger:active,
        .btn-outline-danger.show {
            background-color: #690004 !important;
            color: white !important;
            border-color: #690004 !important;
            box-shadow: none !important;
        }

        .btn-outline-danger:focus {
            box-shadow: none !important;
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

        .service-section {
            padding: 80px 20px;
            background-color: var(--bg-gray);
            text-align: center;
        }

        .service-section h1 {
            text-align: center;
            color: var(--text-dark);
            font-size: 2.5rem;
            margin-bottom: 40px;
            font-weight: 600;
        }

        .servi {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            max-width: 1400px;
            margin: 0 auto 60px;
            padding: 0 20px;
        }

        .serv {
            background: var(--bg-light);
            border-radius: 15px;
            padding: 20px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(220, 53, 69, 0.1);
            display: flex;
            flex-direction: column;
        }

        .serv h2 {
            color: var(--text-dark);
            font-size: 1.3rem;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--accent-color);
            text-align: center;
        }

        .serv h3 {
            color: var(--text-dark);
            font-size: 1rem;
            margin: 10px 0;
            text-align: center;
        }

        .serv ul {
            list-style: none;
            padding: 0;
            margin: 0 0 15px 0;
        }

        .serv ul li {
            margin: 8px 0;
            display: flex;
            align-items: center;
            padding: 5px 10px;
            background: rgba(220, 53, 69, 0.05);
            border-radius: 5px;
        }

        .serv ul li p {
            margin: 0;
            color: var(--text-dark);
            font-size: 0.9rem;
        }

        .serv p:last-child {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--accent-color);
            margin: 15px 0 0 0;
            text-align: center;
        }

        @media (max-width: 1200px) {
            .servi {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 576px) {
            .servi {
                grid-template-columns: 1fr;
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
                 <li><a class="dropdown-item active" href="services.php">Services</a></li>
                 <li><hr class="dropdown-divider"></li>
                 <li><a class="dropdown-item" href="products.php">Products</a></li>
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

    <section class="service-section" id="service">
        <h1 style="padding-bottom: 40px;">Services</h1>
        <h1 style="padding-bottom: 40px;">(Long Coat)</h1>
            <div class="servi">
                <div class="serv">
                    <h2>Small breed</h2>
                    <h3>Includes:</h3>
                    <ul>
                        <li><p>-Haircut</p></li>
                        <li><p>-Bathing</p></li>
                        <li><p>-Blow Dry</p></li>
                        <li><p>-Nail Trim</p></li>
                        <li><p>-Ear cleaning</p></li>
                    </ul>
                    <p>₱500-₱600</p>
                </div>
                <div class="serv">
                    <h2>Medium Breed</h2>
                    <h3>Includes:</h3>
                    <ul>
                        <li><p>-Haircut</p></li>
                        <li><p>-Bathing</p></li>
                        <li><p>-Blow Dry</p></li>
                        <li><p>-Nail Trim</p></li>
                        <li><p>-Ear cleaning</p></li>
                    </ul>
                    <p>₱700-₱800</p>
                </div>
                <div class="serv">
                    <h2>Large Breed</h2>
                    <h3>Includes:</h3>
                    <ul>
                        <li><p>-Haircut</p></li>
                        <li><p>-Bathing</p></li>
                        <li><p>-Blow Dry</p></li>
                        <li><p>-Nail Trim</p></li>
                        <li><p>-Ear cleaning</p></li>
                    </ul>
                    <p>₱900-₱1000</p>
                </div>
                <div class="serv">
                    <h2>XLarge Breed</h2>
                    <h3>Includes:</h3>
                    <ul>
                        <li><p>-Haircut</p></li>
                        <li><p>-Bathing</p></li>
                        <li><p>-Blow Dry</p></li>
                        <li><p>-Nail Trim</p></li>
                        <li><p>-Ear cleaning</p></li>
                    </ul>
                    <p>₱1200-₱1500</p>
                </div>
            </div>
        <div>
        <h1 style="padding-bottom: 40px;">(Short Coat)</h1>
            <div class="servi">
                <div class="serv">
                    <h2>Small breed</h2>
                    <h3>Includes:</h3>
                    <ul>
                        <li><p>-Haircut</p></li>
                        <li><p>-Bathing</p></li>
                        <li><p>-Blow Dry</p></li>
                        <li><p>-Nail Trim</p></li>
                        <li><p>-Ear cleaning</p></li>
                    </ul>
                    <p>₱350</p>
                </div>
                <div class="serv">
                    <h2>Medium Breed</h2>
                    <h3>Includes:</h3>
                    <ul>
                        <li><p>-Haircut</p></li>
                        <li><p>-Bathing</p></li>
                        <li><p>-Blow Dry</p></li>
                        <li><p>-Nail Trim</p></li>
                        <li><p>-Ear cleaning</p></li>
                    </ul>
                    <p>₱500</p>
                </div>
                <div class="serv">
                    <h2>Large Breed</h2>
                    <h3>Includes:</h3>
                    <ul>
                        <li><p>-Haircut</p></li>
                        <li><p>-Bathing</p></li>
                        <li><p>-Blow Dry</p></li>
                        <li><p>-Nail Trim</p></li>
                        <li><p>-Ear cleaning</p></li>
                    </ul>
                    <p>₱600</p>
                </div>
                <div class="serv">
                    <h2>XLarge Breed</h2>
                    <h3>Includes:</h3>
                    <ul>
                        <li><p>-Haircut</p></li>
                        <li><p>-Bathing</p></li>
                        <li><p>-Blow Dry</p></li>
                        <li><p>-Nail Trim</p></li>
                        <li><p>-Ear cleaning</p></li>
                    </ul>
                    <p>₱700</p>
                </div>
            </div>
                <div>
                        <div class="servi">
                            <div class="serv">
                                <h2>Add Ons:</h2>
                                <ul>
                                <li><p>Tooth brush ₱150</p></li>
                                <li><p>Anal Sac ₱150</p></li>
                                </ul>
                            </div>
                        </div>
                </div>
            <a href="appointment.php" class="button" id="appointmentButton">Book an Appointment</a>
            <br>
        </div>
    </section>
    <script src="js/appointment.js"></script>
</body>
</html>