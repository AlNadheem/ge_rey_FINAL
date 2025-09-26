<?php
   session_start();
   require_once('auth/conn.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Geallian Rey Pet Grooming Salon</title>
      <link rel="stylesheet" href="css/style.css">
      <!--Icon Libraries-->
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.5.0/remixicon.css">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
      <!--bootstrap css-->
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

      <style>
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
                  <a class="navbar-brand" href="#">
                  <img src="./photos/logo.png" alt="Bootstrap" width="60" height="60">
                  </a>
               </div>
               </nav>
            <!--figure out how to put user thingy like adzu portal along with bootstrap navbar-->
            <a class="navbar-brand" id="Newnavbar-brand" href="index.php"><span style="color: #690004; font-weight: 650; text-transform: uppercase;">Geallian Rey</span> Pet Grooming Salon</a>   
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavDropdown">
            <ul class="navbar-nav" id="Newnavbar-nav">
               <li class="nav-item">
                  <a class="nav-link active" aria-current="page" href="#home">Home</a>
               </li>
               <li class="nav-item">
               <a class="nav-link" href="#about-content">About</a>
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
               <a class="nav-link" href="#gallery-content">Gallery</a>
               </li>
               <li class="nav-item">
                  <a class="nav-link" href="#contact">Contact</a> 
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

   <main class="main">
      <section class="home-section" id="home"></section>
         <div class="parallax">
            <div class="home-container">
               <div class="home-content">
                  <h1 class="home-title">Pampering Paws, One Fur At A Time</h1>
                  <p class="home-description"> 
                     At Geallian Rey Pet Grooming Salon, we'll take care of all your pet's grooming needs!
                     We'll ensure your pet's style and comfort while
                     always delivering a <span class="special-font">paw-sitive</span> experience.
                  </p>

                  <a href="appointment.php" class="button" id="appointmentButton">Book an Appointment</a>
               </div>
            </div>
         </div>
      </section>

      <!--change this and add more photos-->
      <section class="about-section" id="about" style="padding: 6rem 0 4rem 0; background-color: #f8f9fa;">
         <div class="about-container" id="about-content" style="max-width: 1200px; margin: 0 auto; padding: 0 1rem;">
            <div class="about-content" style="display: flex; align-items: center; gap: 3rem;">
               <div class="about-image" style="flex: 0.8;">
                  <img src="photos/salon.jpg" alt="Pet Grooming Salon" class="about-img" style="width: 100%; height: auto; object-fit: contain; border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
               </div>
               <div class="about-data" style="flex: 1;">
                  <h2 class="section-title" style="color: #690004; font-size: 2.5rem; margin-bottom: 1.5rem; font-weight: 600;">Learn More About Us</h2>
                  <p class="about-description" style="font-size: 1.1rem; line-height: 1.6; color: #333; margin-bottom: 2rem;">
                     At Geallian Rey Pet Grooming Salon, we take pride in providing top-notch grooming for your pets. 
                     Whether it's a bath, trim, or nail clip, our friendly and experienced team treats every pet like family. 
                     We focus on making sure your furry friend feels comfortable and leaves looking great.
                  </p>
                  <div class="about-features" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-top: 2rem;">
                     <div class="feature" style="text-align: center; padding: 1.5rem; background: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05); transition: all 0.3s ease; cursor: pointer;" onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 8px 16px rgba(105, 0, 4, 0.2)'; this.style.backgroundColor='#fff5f5';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 4px rgba(0, 0, 0, 0.05)'; this.style.backgroundColor='white';">
                        <i class="ri-heart-line" style="font-size: 2rem; color: #690004; margin-bottom: 1rem; transition: transform 0.3s ease;" onmouseover="this.style.transform='scale(1.2)'" onmouseout="this.style.transform='scale(1)'"></i>
                        <h3 style="color: #333; font-size: 1.2rem; margin-bottom: 0.5rem; transition: color 0.3s ease;" onmouseover="this.style.color='#690004'" onmouseout="this.style.color='#333'">Loving Care</h3>
                        <p style="color: #666; font-size: 0.9rem;">We treat every pet with love and attention</p>
                     </div>
                     <div class="feature" style="text-align: center; padding: 1.5rem; background: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05); transition: all 0.3s ease; cursor: pointer;" onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 8px 16px rgba(105, 0, 4, 0.2)'; this.style.backgroundColor='#fff5f5';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 4px rgba(0, 0, 0, 0.05)'; this.style.backgroundColor='white';">
                        <i class="ri-star-line" style="font-size: 2rem; color: #690004; margin-bottom: 1rem; transition: transform 0.3s ease;" onmouseover="this.style.transform='scale(1.2)'" onmouseout="this.style.transform='scale(1)'"></i>
                        <h3 style="color: #333; font-size: 1.2rem; margin-bottom: 0.5rem; transition: color 0.3s ease;" onmouseover="this.style.color='#690004'" onmouseout="this.style.color='#333'">Expert Service</h3>
                        <p style="color: #666; font-size: 0.9rem;">Professional grooming by experienced staff</p>
                     </div>
                     <div class="feature" style="text-align: center; padding: 1.5rem; background: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05); transition: all 0.3s ease; cursor: pointer;" onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 8px 16px rgba(105, 0, 4, 0.2)'; this.style.backgroundColor='#fff5f5';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 4px rgba(0, 0, 0, 0.05)'; this.style.backgroundColor='white';">
                        <i class="ri-shield-check-line" style="font-size: 2rem; color: #690004; margin-bottom: 1rem; transition: transform 0.3s ease;" onmouseover="this.style.transform='scale(1.2)'" onmouseout="this.style.transform='scale(1)'"></i>
                        <h3 style="color: #333; font-size: 1.2rem; margin-bottom: 0.5rem; transition: color 0.3s ease;" onmouseover="this.style.color='#690004'" onmouseout="this.style.color='#333'">Safe & Clean</h3>
                        <p style="color: #666; font-size: 0.9rem;">Maintained with the highest hygiene standards</p>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>

      <!--update this dsdasd this is nto that needed, but if pwede instead of gallery this can also be user reviews along with gallery, like
      module slider (?) but too much frfr , just update gallery-->
      <section class="gallery-section" id="gallery" style="padding: 5rem 0; background-color: white;">
         <div class="gallery-container" id="gallery-content" style="max-width: 1200px; margin: 0 auto; padding: 0 1rem;">
            <h2 class="section-title" style="color: #690004; font-size: 2.5rem; margin-bottom: 2rem; text-align: center;">Our Gallery</h2>
            
            <div id="galleryCarousel" class="carousel slide" data-bs-ride="carousel" style="border-radius: 15px; overflow: hidden; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
               <!-- Carousel Indicators -->
               <div class="carousel-indicators">
                  <button type="button" data-bs-target="#galleryCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                  <button type="button" data-bs-target="#galleryCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                  <button type="button" data-bs-target="#galleryCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                  <button type="button" data-bs-target="#galleryCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
                  <button type="button" data-bs-target="#galleryCarousel" data-bs-slide-to="4" aria-label="Slide 5"></button>
                  <button type="button" data-bs-target="#galleryCarousel" data-bs-slide-to="5" aria-label="Slide 6"></button>
               </div>

               <!-- Carousel Items -->
               <div class="carousel-inner">
                  <div class="carousel-item active">
                     <img src="photos/about-photo/1.jpg" class="d-block w-100" alt="Happy Pets" style="height: 400px; object-fit: cover; object-position: center;">
                     <div class="carousel-caption d-none d-md-block" style="background: rgba(0, 0, 0, 0.5); padding: 20px; border-radius: 10px;">
                        <h3>Happy Pets</h3>
                        <p>After their grooming session</p>
                     </div>
                  </div>
                  <div class="carousel-item">
                     <img src="photos/about-photo/2.jpg" class="d-block w-100" alt="Professional Care" style="height: 400px; object-fit: cover; object-position: center;">
                     <div class="carousel-caption d-none d-md-block" style="background: rgba(0, 0, 0, 0.5); padding: 20px; border-radius: 10px;">
                        <h3>Professional Care</h3>
                        <p>Expert grooming services</p>
                     </div>
                  </div>
                  <div class="carousel-item">
                     <img src="photos/about-photo/3.jpg" class="d-block w-100" alt="Stylish Cuts" style="height: 400px; object-fit: cover; object-position: center;">
                     <div class="carousel-caption d-none d-md-block" style="background: rgba(0, 0, 0, 0.5); padding: 20px; border-radius: 10px;">
                        <h3>Stylish Cuts</h3>
                        <p>Trendy pet hairstyles</p>
                     </div>
                  </div>
                  <div class="carousel-item">
                     <img src="photos/about-photo/4.jpg" class="d-block w-100" alt="Clean & Fresh" style="height: 400px; object-fit: cover; object-position: center;">
                     <div class="carousel-caption d-none d-md-block" style="background: rgba(0, 0, 0, 0.5); padding: 20px; border-radius: 10px;">
                        <h3>Clean & Fresh</h3>
                        <p>Complete grooming package</p>
                     </div>
                  </div>
                  <div class="carousel-item">
                     <img src="photos/about-photo/5.jpg" class="d-block w-100" alt="Happy Customers" style="height: 400px; object-fit: cover; object-position: center;">
                     <div class="carousel-caption d-none d-md-block" style="background: rgba(0, 0, 0, 0.5); padding: 20px; border-radius: 10px;">
                        <h3>Happy Customers</h3>
                        <p>Satisfied pet parents</p>
                     </div>
                  </div>
                  <div class="carousel-item">
                     <img src="photos/about-photo/6.jpg" class="d-block w-100" alt="Quality Service" style="height: 400px; object-fit: cover; object-position: center;">
                     <div class="carousel-caption d-none d-md-block" style="background: rgba(0, 0, 0, 0.5); padding: 20px; border-radius: 10px;">
                        <h3>Quality Service</h3>
                        <p>Premium grooming experience</p>
                     </div>
                  </div>
               </div>

               <!-- Carousel Controls -->
               <button class="carousel-control-prev" type="button" data-bs-target="#galleryCarousel" data-bs-slide="prev">
                  <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Previous</span>
               </button>
               <button class="carousel-control-next" type="button" data-bs-target="#galleryCarousel" data-bs-slide="next">
                  <span class="carousel-control-next-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Next</span>
               </button>
            </div>

            <!-- View More Gallery Button -->
            <div class="text-center mt-4">
               <a href="gallery.php" class="btn btn-outline-danger" style="color: #690004; border-color: #690004; padding: 12px 30px; font-size: 1.1rem; transition: all 0.3s ease;" onmouseover="this.style.backgroundColor='#690004'; this.style.color='white';" onmouseout="this.style.backgroundColor='transparent'; this.style.color='#690004';">
                  <i class="ri-gallery-line me-2"></i>View Full Gallery
               </a>
            </div>
         </div>
      </section>

    </main>

    <!--offers button not working-->
    <section class="footer" id="contact"> 
        <div class="social">
            <a href="https://www.facebook.com/profile.php?id=100092677122654" target="_blank"> <i class="fab fa-facebook"></i></a>
            <br>
            <a href="#contact"> <i class="ri-mail-line"></i> sanagustinjanet05@gmail.com</a> 
            <a href="#contact"> <i class="fa-brands fa-square-whatsapp"></i> 0955 361 9442</a>
        </div>

        <ul>
            <li><a href="#home" class="foot-link">Home</a></li>
            <li><a href="#about" class="foot-link">About us</a></li>
            <li><a href="#gallery" class="foot-link">Gallery</a></li>
            <li><a href="#contact" class="foot-link">Contact</a></li>
        </ul>
        <p class="copyright"> Geallian Rey Pet Grooming Salon @ 2024</p>
   </section>

   <script src="js/pet.js"></script>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>