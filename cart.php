<?php 

session_start();

if(isset($_POST['add_to_cart'])){


  //if user aready cart
    if(isset($_SESSION['cart'])){

      $products_array_ids = array_column($_SESSION['cart'],"id"); // [2,3,4,10,15,22]
      // if product add or not on cart
      if(!in_array($_POST['id'], $products_array_ids) ){

        $id = $_POST['id'];


        $product_array = array(
      
          'id' => $_POST['id'],
          'name' => $_POST['name'],
          'price' => $_POST['price'],
          'image' => $_POST['image'],
          'quantity' => $_POST['quantity']
 
       );
 
         $_SESSION['cart'][$id] = $product_array;


         
      
        //product aready add
      }else{
      
        echo '<script>alert("Product was already to cart")</script>';
        
        
      

      }
      //if this is the first product
    }else{

     $id = $_POST['id'];
     $name = $_POST['name'];
     $price = $_POST['price'];
     $image = $_POST['image'];
     $quantity = $_POST['quantity'];

    

     $product_array = array(
      
      'id' => $id,
      'name' => $name,
      'price' => $price,
      'image' => $image,
      'quantity' => $quantity

      );

    $_SESSION['cart'][$id] = $product_array;
    // [ 2=>[] , 3=>[], 5=>[]   ]
    }

  
    //calculate total
    calculateTotalCart();

  






 //remove product to cart
}else if(isset($_POST['remove_product'])){

  $id = $_POST['id'];
  unset($_SESSION['cart'][$id]);

  //calculate total
  calculateTotalCart();


}else if(isset($_POST['edit_quantity'])){

  //we get id and quantity form the form
    $id = $_POST['id'];
    $quantity = $_POST['quantity'];


    //get the product array form the session para ma ka gets ko if edit ko
    $product_array = $_SESSION['cart'][$id];
    
    // update product quantity
    $product_array['quantity'] = $quantity;
    

    // return to its place 
    $_SESSION['cart'][$id] = $product_array;


    //calculate total

    calculateTotalCart();





}else{
   //header('location: index.php');


}

function calculateTotalCart(){
  
   $total = 0;



  foreach($_SESSION['cart'] as $key => $value){

     $product =  $_SESSION['cart'][$key];

     $price = $product['price'];
     $quantity = $product['quantity'];

     $total = $total + ($price * $quantity);


  }

      $_SESSION['total'] = $total;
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

    <!-----cart----->

    <section class="cart container my-5 py-5">
        <div class="container mt-5">
           <h2 class="font-weight-bolde">Your Cart</h2> 
           <hr>
        </div>

        <table class="mt-5 pt-5">
            <tr>
                <th>Product</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>
        

          
            <?php foreach($_SESSION['cart'] as $key => $value){ ?>



            <tr>
                <td>
                    <div class="productinfo">
                        <img src="/photo/<?php echo $value['image']; ?>"/>
                        <div>
                            <p><?php echo $value['name']; ?></p>
                            <small><span>₱</span><?php echo $value['price']; ?></small>
                            <br>
                            <form method="POST" action="cart.php">
                            <input type="hidden" name="id" value="<?php echo $value['id']; ?>"/>
                            <input type="submit" name="remove_product" class="remove-btn" value="remove"/>
                            </form>
                             
                        </div>
                    </div>
            
                </td>

                <td>
                     
                     <form method="POST" action="cart.php">
                        <input type="hidden" name="id" value="<?php echo $value['id']; ?>"/>
                        <input type="number" name="quantity" value="<?php echo $value['quantity']; ?>">
                        <input type="submit" class="edit-btn" value="edit" name="edit_quantity"/>
                     </form>
                       
                </td>
                     
                <td>
                    <span>₱</span>
                    <span class="productprice"><?php echo $value['quantity'] * $value['price']; ?></span>

                </td>

            </tr>


          <?php } ?>

        </table>
                  
        <div class="carttotal">
          <table>
           <!-- <tr>
              <td>subtotal</td>
              <td>₱1k</td>
            </tr> -->
          
            <td>total</td>
            <td>₱<?php echo $_SESSION['total']; ?></td>

          </table>
        </div>
        <div class="checkout-container">
          <form method="POST" action="checkout.php">
          <input type="submit" class="btn checkout-btn" value="checkout" name="checkout">

          </form>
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
 