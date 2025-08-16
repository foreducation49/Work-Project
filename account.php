<?php
session_start();

// Redirect to login page if not logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Handle logout
if (isset($_GET['logout'])) {
    // Unset all session variables
    session_unset();
    // Destroy the session
    session_destroy();
    // Redirect to the login page
    header('Location: login.php');
    exit;
}
?>










<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="./css/style.css">
    <title>Login</title>
</head>
<body>
 <!-----NAVBAR----->
 <nav class="navbar navbar-expand-lg bg-body-tertiary bg-white py-lg-3 fixed-top">
        <div class="container">
          <img class="logo" src="./photo/logo.jpg"/>
          <h2 class="brand">CodeFit</h2>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse nav-buttons" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
              
              <li class="nav-item">
                <a class="nav-link" href="index.php">Home</a>
              </li>

              <li class="nav-item">
                <a class="nav-link" href="service.php">Service</a>
              </li>

              <li class="nav-item">
                <a class="nav-link" href="workout.php">Workout</a>
              </li>

              <li class="nav-item">
                <a class="nav-link" href="shop.php">Shop</a>
              </li>

              <li class="nav-item">
                <a class="nav-link" href="About Us.php">About Us</a>
              </li>
              <li class="nav-item">
                <a href="cart.php"><i class="fa-sharp fa-solid fa-bag-shopping"></i></a>
               <a href="account.php"><i class="fa-solid fa-user"></i></a> 
              </li> 
            </ul>           
          </div>
        </div>
</nav>
     <!-- Account -->
<section class="my-5 py-5">
        <div class="row container mx-auto">
            <div class="text-center mt-3 pt-5 col-lg-6 col-md-12 col-sm-12">
              <h3 class="font-weight-bold">Account Info</h3>
              <hr class="mx-auto">
              <div class="accouunt-info">
                <p>name:<span> <?php if(isset($_SESSION['user_name']))  { echo $_SESSION['user_name']; } ?> </span></p>
                <p>email:<span> <?php if(isset($_SESSION['user_email']))  { echo $_SESSION['user_email']; } ?></span></p>
                <p><a href="#order" id="order-btn">your order</a></p>
                <p><a href="account.php?logout=1" id="logout-btn">logout</a></p>
              </div>
            </div>
            <div class="col-lg-6 col-md-12 col-sm-12">
              <form id="account-form">
                <h3>change Password</h3>
                <hr class="mx-auto">
                <div class="form-group">
                  <label>Password</label>
                  <input type="password" class="form-control" id="account-password" name="Password" placeholder="Password" required>
                </div>
                <div class="form-group">
                  <label>Confirm Password</label>
                  <input type="password" class="form-control" id="account-password-confirm" name="Confirm Password" placeholder="Confirm Password" required>
                </div>
                <div class="form-group">
                  <input type="Submit" value="Change Password" class="btn" id="change-pass-btn">
                </div>
              </form>
            </div>
        </div>
</section>


        <!-- Orders -->    
<section id="order" class="orders container my-5 py-3">
      <div class="container mt-2">
         <h2 class="font-weight-bolde text-center">Your Orders</h2> 
         <hr class="mx-auto">
      </div>
      <table class="mt-5 pt-5">
          <tr>
              <th>Product</th>
              <th>Date</th>           
          </tr>
          <tr>
              <td>
                 <div class="product-info">
                  <img src="/photo/shop.jpg" />
                  <p class="mt-3">Barbel</p>
                 </div>  
              </td>
                  
              <td>
                <span>2024/16/5</span>
              </td>
          </tr>
      </tr>
      </table>
</section>



            <!---Fotter-->
    <footer class="mt-5 py-5">
        <div class="row container mx-auto pt-5">
          <div class="footer-one col-lg-3 col-md-6 col-sm-12">
           <img class="logo" src="photo/logo.jpg" /> 
           <p class="pt-3">Remember, consistency is key on your fitness journey</p>
          </div>
  
          <div class="footer-one col-lg-3 col-md-6 col-sm-12">
            <h5 class="pb-2">Featured</h5>
            <ul class="text-uppercase">
              <li><a href="#">Workout</a></li>
              <li><a href="#">Shop</a></li>
              <li><a href="#">Gain</a></li>
              <li><a href="#">Burn Muscle</a></li>
            </ul>
           </div>
   
           <div class="footer-one col-lg-3 col-md-6 col-sm-12">
            <h5 class="pb-5">Contact Us</h5>
            <div>
              <h6 class="text-uppercase">Address</h6>
              <p>123 blk mapayapa house</p>
            </div>
  
            <div>
              <h6 class="text-uppercase">Phone</h6>
              <p>+6373248324678</p>
            </div>
  
            <div>
              <h6 class="text-uppercase">Email</h6>
              <p>housejsakddhkjd@gmail.com</p>
            </div>
  
           </div>
  
           <div class="footer-one col-lg-3 col-md-6 col-sm-12">
            <h5 class="pb-2">instagram</h5>
            <div class="row">
              <img src="photo/back.png" class="img-fluid w-25 h-100 m-2" />
              <img src="photo/back.png" class="img-fluid w-25 h-100 m-2" />
              <img src="photo/back.png" class="img-fluid w-25 h-100 m-2" />
              <img src="photo/back.png" class="img-fluid w-25 h-100 m-2" />
              <img src="photo/back.png" class="img-fluid w-25 h-100 m-2" />
            </div>
           </div>
  
        </div>
  
        <div class="copyright mt-5">
          <div class="row container mx-auto">
            <div class="col-lg- col-md-5 col-sm-12 mb-4">
              <img src="photo/payment.png"/>
            </div>
  
            <div class="col-lg- col-md-5 col-sm-12 mb-4 text-nowrap mb-2">
              <p>Workout @2024 All Right Reserved</p>
            </div>
            <div class="col-lg- col-md-5 col-sm-12 mb-4 ">
              <a href="#"><i id="icon" class="fab fa-facebook"></i></a>
              <a href="#"><i class="fab fa-instagram"></i></a>
              <a href="#"><i class="fab fa-tiktok"></i></a>
            </div>
          </div>
        </div>
  
      </footer>   
  
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
  </html>