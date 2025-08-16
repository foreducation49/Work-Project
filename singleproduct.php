<?php


include('server/connection.php');


if(isset($_GET['id'])){

$id = $_GET['id'];

  $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
  $stmt->bind_param("i", $id);

  $stmt->execute();
  
  
  $product = $stmt->get_result();//[]
  
  
  
  

  //no product id given
}else{

  header('location: index.php');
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
    <title>Home</title>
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
 
         <!-- singleprudoct -->
         <section class="container singleproduct my-5 pt-5">
            <div class="row mt-5">

              <?php while($row = $product->fetch_assoc()){ ?>

              

                <div class="col-lg-5 col-md-6 col-sm-12">
                    <img class="img-fluid w-100 pb-1" src="/photo/<?php echo $row['image']; ?>" id="mainimg"/>
                    <div class="small-img-group">
                        <div class="small-img-col">
                            <img src="/photo/<?php echo $row['image']; ?>" width="100%" class="small-img"/>
                        </div>
                        <div class="small-img-col">
                            <img src="/photo/<?php echo $row['image']; ?>" width="100%" class="small-img"/>
                        </div>
                        <div class="small-img-col">
                            <img src="/photo/<?php echo $row['image']; ?>" width="100%" class="small-img"/>
                        </div>
                       
                    </div>
                </div>

                

                <div class="col-lg-6 col-md-12 col-sm-12">
                    <h6>Barbel</h6>
                    <h3 class="py-4"><?php echo $row['name']; ?></h3>
                    <h2><?php echo $row['price']; ?></h2>


                     <form method="POST" action="cart.php">
               <input type="hidden" name="id" value="<?php echo $row['id']; ?>"/>
               <input type="hidden" name="image" value="<?php echo $row['image']; ?>"/>
               <input type="hidden" name="name" value="<?php echo $row['name']; ?>"/>
               <input type="hidden" name="price" value="<?php echo $row['price']; ?>"/>
               



                    <input type="number" name="quantity" value="1"/>
                    <button class="buy-btn" type="submit" name="add_to_cart">Add To Cart</button>


                    </form>
      
                    <h4 class="mt-5 mb-5">product Details</h4>
                    <span>the detail of this product are good</span>
                </div>

              

                <?php } ?>

            </div>
         </section>


       
          <!-- similar product -->
         <section id="similar-products" class="my-5 pb-5">
            <div class="container text-center mt-5 py-5">
              <h3>Similar Product</h3>
              <hr>
            </div>
            <div class="row mx-auto container-fluid">
              <div class="product text-center col-lg-3 col-md-4 col-sm-12">
                <img class="img-fluid mb-3" src="/photo/shop.jpg"/>
                <div class="star">
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                </div>
                <h5 class="p-name">barbel</h5>
                <h4 class="p-price">5000</h4>
                <button class="buy-btn">Buy Now</button>
              </div>

              <div class="product text-center col-lg-3 col-md-4 col-sm-12">
                <img class="img-fluid mb-3" src="/photo/shop2.jpg"/>
                <div class="star">
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                </div>
                <h5 class="p-name">barbel</h5>
                <h4 class="p-price">5000</h4>
                <button class="buy-btn">Buy Now</button>
              </div>

              <div class="product text-center col-lg-3 col-md-4 col-sm-12">
                <img class="img-fluid mb-3" src="/photo/shop3.jpg"/>
                <div class="star">
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                </div>
                <h5 class="p-name">Roll Baber</h5>
                <h4 class="p-price">5000</h4>
                <button class="buy-btn">Buy Now</button>
              </div>

              <div class="product text-center col-lg-3 col-md-4 col-sm-12">
                <img class="img-fluid mb-3" src="/photo/shop4.jpg"/>
                <div class="star">
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                </div>
                <h5 class="p-name">Gym Eqipment</h5>
                <h4 class="p-price">5000</h4>
                <button class="buy-btn">Buy Now</button>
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
  
      <script>
       
      var mainimg = document.getElementById("mainimg");
      var smallimg = document.getElementsByClassName("small-img");

      for(let i=0; i<4; i++){
        smallimg[i].onclick = function(){
        mainimg.src = smallimg[i].src;
      }
      }

    
  


      </script>

  </body>
  </html>      