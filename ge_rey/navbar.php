<!--this is essentially just specifically for the files in the user folder because im insane like that-->

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Geallian Rey Pet Grooming Salon</title>
    <!--Icon Libraries-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.5.0/remixicon.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css" integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
   
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

</head>

<!--navbar-->
<nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <nav class="navbar bg-body-tertiary">
               <div class="container">
                  <a class="navbar-brand" href="#">
                  <img src="../photos/logo.png" alt="Bootstrap" width="60" height="60">
                  </a>
               </div>
            </nav>
            <a class="navbar-brand" id="Newnavbar-brand" href="#"><span style="color: #690004; font-weight: 650; text-transform: uppercase;">Geallian Rey</span> Pet Grooming Salon</a>               <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavDropdown">
            <ul class="navbar-nav" id="Newnavbar-nav">
               <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="../index.php">Home</a>
               </li>
               <li class="nav-item">
               <a class="nav-link" href="../index.php#about">About</a>
               </li>
               <li class="nav-item dropdown">
               <a class="nav-link dropdown-toggle" href="" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                  Offers
               </a>
               <ul class="dropdown-menu">
                 <li><a class="dropdown-item" href="services.php">Services</a></li>
                 <li><a class="dropdown-item" href="products.php">Products</a></li>
               </ul>
               </li>
               <li class="nav-item">
               <a class="nav-link" href="../index.php#gallery">Gallery</a>
               </li>
               <li class="nav-item">
                  <a class="nav-link" href="../index.php#contact">Contact</a> 
               </li>
            </ul>
            <?php if (!isset($_SESSION['user'])): ?>
                  <a class="btn btn-outline-primary ms-auto" href="login.php">Login</a>
               <?php else: ?>
                  <div class="dropdown ms-auto">
                     <button class="btn btn-outline-primary dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <?php echo htmlspecialchars($_SESSION['user']['name']); ?>
                     </button>
                     <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li><a class="dropdown-item" href="user/dashboard.php">Dashboard</a></li> 
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="../logout.php">Logout</a></li>
                     </ul>
                  </div>
               <?php endif; ?> 
            </div>
        </div>
   </nav>

<!--bootstrap js-->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
