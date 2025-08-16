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
   
     <!-- service -->
        
     <section id="service" class="my-5 py-6">
      <div class="container text-center mt-5 pt-5">
        <h1 class="form-weight-bold">Service</h1>
      </div>
      <div class="card-name">
        <div class="card">
          <img src="/photo/person1.jpg"/>
          <div class="content">
            <h3>Trainor 1</h3>
            <p>actor and expert on gym and calisthenic <br>With personalized workout plans, tailored nutrition guidance, and unwavering support, I strive to inspire, motivate, and educate my clients every step of the way. </p>
            <a href="" class="train-btn">view more</a>
          </div>
        </div>
      </div>

      <div class="card-name">
        <div class="card">
          <img src="/photo/person2.jpg"/>
          <div class="content">
            <h3>Trainor 2</h3>
            <p>actor and expert on gym and calisthenic <br>With personalized workout plans, tailored nutrition guidance, and unwavering support, I strive to inspire, motivate, and educate my clients every step of the way. </p>
            <a href="" class="train-btn">view more</a>
          </div>
        </div>
      </div>

      <div class="card-name">
        <div class="card">
          <img src="/photo/person3.jpg"/>
          <div class="content">
            <h3>Trainor 3</h3>
            <p>actor and expert on gym and calisthenic <br>With personalized workout plans, tailored nutrition guidance, and unwavering support, I strive to inspire, motivate, and educate my clients every step of the way. </p>
            <a href="" class="train-btn">view more</a>
          </div>
        </div>
      </div>

      <div class="card-name">
        <div class="card">
          <img src="/photo/person4.jpg"/>
          <div class="content">
            <h3>Trainor 4</h3>
            <p>actor and expert on gym and calisthenic <br>With personalized workout plans, tailored nutrition guidance, and unwavering support, I strive to inspire, motivate, and educate my clients every step of the way. </p>
            <a href="" class="train-btn">view more</a>
          </div>
        </div>
      </div>        
     </section>

     <section id="plan" class="contain-price">
      <h2 class="headerprice">Our Pricing Plan</h2>
      <p class="subheader">
        our pricing plan come with varios membership tiers.each trainor have different preference and fitness aspiration
      </p>
      <div class="pricegrind">
        <div class="price-card">
          <div class="price-card-content">
            <h4>15-Days</h4>
            <h3>1500</h3>
            <p><i class="fa-solid fa-check"></i> Pro Gym
            </i></p>
          </p>
          <p><i class="fa-solid fa-check"></i> Smart Workout Plan
          </i></p>
        </p>
        <p><i class="fa-solid fa-check"></i> Pure Gym
        </i></p>
      </p>
        <button class="btn-price">apply now</button>
          </div>
        </div>

        <div class="price-card">
          <div class="price-card-content">
            <h4>1-Months & 15 days</h4>
            <h3>2500</h3>
            <p><i class="fa-solid fa-check"></i> Hybrid home&gym
            </i></p>
          </p>
          <p><i class="fa-solid fa-check"></i> home workout
          </i></p>
        </p>
        <p><i class="fa-solid fa-check"></i> hybrid Workout
        </i></p>
      </p>
        <button class="btn-price">apply now</button>
          </div>
        </div>

        <div class="price-card">
          <div class="price-card-content">
            <h4>3-Months</h4>
            <h3>3000</h3>
            <p><i class="fa-solid fa-check"></i> Gym & Home
            </i></p>
          </p>
          <p><i class="fa-solid fa-check"></i> at home workout
          </i></p>
        </p>
        <p><i class="fa-solid fa-check"></i> calisthenic
        </i></p>
      </p>
        <button class="btn-price">apply now</button>
          </div>
        </div>

        <div class="price-card">
          <div class="price-card-content">
            <h4>6-Months</h4>
            <h3>3500</h3>
            <p><i class="fa-solid fa-check"></i> include all pakege plan
            </i></p>
          </p>
          <p><i class="fa-solid fa-check"></i> at home workout
          </i></p>
        </p>
        <p><i class="fa-solid fa-check"></i> Free Coffe
        </i></p>
      
    
        <button class="btn-price">apply now</button>
          </div>
        </div>



      </div>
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