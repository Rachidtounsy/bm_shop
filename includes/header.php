<?php 
session_start();
include("includes/db.php") ;
include("functions/functions.php");

?>
<?php 

if(isset($_GET['pro_id'])){
    
  $product_id = $_GET['pro_id'];
  
  $get_product = "select * from products where product_id='$product_id'";
  
  $run_product = mysqli_query($con,$get_product);
  
  $row_product = mysqli_fetch_array($run_product);
  
  $p_cat_id = $row_product['p_cat_id'];
  
  $pro_title = $row_product['product_title'];
  
  $pro_price = $row_product['product_price'];
  
  $pro_desc = $row_product['product_desc'];
  
  $pro_img1 = $row_product['product_img1'];
  
  $pro_img2 = $row_product['product_img2'];
  
  $pro_img3 = $row_product['product_img3'];
  
  $get_p_cat = "select * from product_categories where p_cat_id='$p_cat_id'";
  
  $run_p_cat = mysqli_query($con,$get_p_cat);
  
  $row_p_cat = mysqli_fetch_array($run_p_cat);
  
  $p_cat_title = $row_p_cat['p_cat_title'];
  
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BM Shop  </title>
  <meta http-equiv=”Content-Type” content=”text/html; charset=windows-1256″>
  <meta name="BM-Shop" content="Shop-vêtements- " /> 
  <meta  name="description" content="BM-Shop est un site commercial, dont l’objectif principal est de commercialiser et de vendre les vêtements"/>
  <meta name="author" content="Rachid Tounsy"/>
  <link rel="stylesheet" href="styles/bootstrap-337.min.css">
  <link rel="stylesheet" href="font-awsome/css/font-awesome.min.css">
  <link rel="stylesheet" href="styles/style.CSS">
  <link rel="SHORTCUT ICON" href="../images/ecom-bmShop-logo.png"/>
    
</head>
<body>
<?php

     $message_salutation = "select * from salutations LIMIT 0,1 ";
    
     $run_message_salutation = mysqli_query($db,$message_salutation);
     while($row_message_salutations=mysqli_fetch_array($run_message_salutation)){
     
     $salutation_text =$row_message_salutations['salutation_text'];
       echo " <div class='marquee'><marquee hspace='100' vspace='1' loop='100' scrollamout='20' behavior='scroll' direction='left'>      <h4>    $salutation_text      </h4>   </marquee></div>";
     }
?>

<div id="top"><!--  Tpo Begin -->
    <div class="container"><!--  container Begin -->  
            <div class="col-md-6 offer"><!--  col-md-6 offer Begin -->       

              <a href="checkout.php"> <?php items();?> Items Tn Your Cart | Total Price :<?php total_price();?></a>
            </div><!--  col-md-6 offer Finish -->
        <div class="col-md-6"><!--  col-md-6  Begin -->      
          <ul class="menu"><!--  menu  Begin -->
              <li> <a href="customer_register.php">Register</a>
              </li>  <li> <a href="customer/my_account.php">My Account</a> </li>
              <li>  <a href="cart.php">Go To Cart</a> </li>
              <li> <a href="checkout.php">
              <?php 
                           
                           if(!isset($_SESSION['customer_email'])){
                       
                                echo "<a href='checkout.php'> Login </a>";

                               }else{

                                echo " <a href='logout.php'> Log Out </a> ";

                               }
                           
                           ?>
              
              </a> </li>
          </ul> <!--  menu  Finish -->
        </div><!--  col-md-6  Finish -->
    </div><!--  container Finish -->
</div>  <!--  Tpo Finish -->


<!----------------------- navbar navbar-default  Begin---------------------------->
<div id="navbar" class="navbar navbar-default">
    <div class="container"> 
      <div class="navbar-header">
          
            <a href="index.php" class="navbar-brand home">
                <img src="images/ecom-bmShop-logo.png" alt=" logo web site " class="hidden-xs">
                <img src="images/bm shop phone.png" alt="logo web site mobole" class="visible-xs">
            </a> 

            <button class="navbar-toggle" data-toggle="collapse" data-target="#navigation">
                <span class="sr-only">Toggle Navigation</span>
                <i class="fa fa-align-justify"></i>
            </button>

            <button class="navbar-toggle" data-toggle="collapse"  data-target="#search">
                <span class="sr-only">Toggle search</span>
                <i class="fa fa-search"></i>
            </button>
            
        </div>
    
      <div class="navbar-collapse collapse" id="navigation">

      <div class="padding-nav">
      <ul class="nav navbar-nav left">
        <li class="<?php if($active=='Home')echo 'active'; ?>">
            <a href="index.php">Home</a>
        </li>
        <li class="<?php if($active=='Shop')echo 'active'; ?>">
        <a href="shop.php">Shop</a>
        </li>
        <li class="<?php if($active=='Account')echo 'active'; ?>">
                         <?php 
                           
                           if(!isset($_SESSION['customer_email'])){
                               
                               echo"<a href='checkout.php'>My Account</a>";
                               
                           }else{
                               
                              echo"<a href='customer/my_account.php?my_orders'>My Account</a>"; 
                               
                           }
                           
                           ?>
        </li>
        <li class="<?php if($active=='Cart')echo 'active'; ?>">
        <a href="cart.php">Shopping Cart</a>
        </li>
        <li class="<?php if($active=='Contact')echo 'active'; ?>">
        <a href="contact.php">Contact Us</a>
        </li>
      </ul>
      </div>  

      <a href="cart.php" class="btn navbar-btn btn-primary right"> 
            <i class="fa fa-shopping-cart"></i>
            <span> <?php items();?> Ttems In Your Cart</span>
      </a> <!--btn navbar-btn-primary Finish-->
  
      <!-- <img src="images/moon.PNG" alt="" id="icon" style="height:40px;">-->
<style>
  
    #icon
    {
    width: 50px;
    height: 50px;
    cursor: pointer;
    }
</style>

<script>
       var icon=document.getElementById("icon");
       icon.onclick=function(){
           document.body.classList.toggle("dark-theme");
           if(document.body.classList.contains("dark-theme"))
           {
               icon.src="images/sun.PNG";
               document.body.style.background="#212121";
               
           }
           else
           {
            icon.src="images/moon.PNG";
            
            document.body.style.background="#fff";
           }
       }

   </script>



    <div class="navbar-collapse collapse right"><!-- navbar-collapse collapse right Begin-->

          <button class="btn btn-primary navbar-btn " type="button" data-toggle="collapse"   data-target="#search"><!-- btn btn-primary navbar-btn Begin-->
              <span class="sr-only">Toggle Search </span>
              <i class="fa fa-search"></i>
          </button><!-- btn btn-primary navbar-btn Finish-->
              
    </div><!-- navbar-collapse collapse right Finish-->


      <div class="collapse clearfix" id="search"> 
            <form method="POST" action="results.php" class="navbar-form">
            <div class="input-group">
            <input type="text" class="form-control" placeholder="Search" name="user_query" required >
            <span class="input-group-btn">
            <button type="submit" name="search" value="Search" class="btn btn-primary">
            <i class="fa fa-search"></i>
            </button>
            </span>
            </div>
            
            </form>
      </div>

    </div>
    </div>
</div>
<!------------------------------------ navbar navbar-default Finish ----------------------------->

