<?php 
$active='Account';
 include ("includes/header.php");
?>

<!----------------------------------------------------------------------------------------->
<div id="content"> <!-- #content Begin -->
      <div class="container">  <!-- container Begin -->
            <div class="col-md-12">  <!-- #content Begin -->
                
              <ul class="breadcrumb">  <!-- breadcrumb Begin -->
                  <li>
                      <a href="index.php">Home</a>
                  </li>
                  <li>
                  Register
                  </li>
              </ul><!-- breadcrumb Finish -->
            </div> <!-- col-md-12 Finish -->
           <div class="col-md-3"> <!-- col-md-3 Begin -->
               <?php include("includes/sidebar.php") ?>
            </div> <!-- col-md-3 Finish -->
               <!------------------------------------------------------------------------------------>
    <div class="col-md-9"> <!-- col-md-9 Begin -->
        <div class="box"><!-- box Begin -->
            <div class="box-header"><!--box-header Begin -->
           
                 <h2 class="text-center">Register a new account</h2>
             
            
         <?php 
         
         if(isset($_SESSION['err']))
         {
             ?>
            <div class="alert alert-danger "><?php echo $_SESSION['err']; ?></div>
             <?php
             for($i=0; $i<100000; $i++){
                 if($i == 10000){
                     unset($_SESSION['err']);
                 }
             }
         }
         ?>
            <form action="customer_register.php" method="POST" enctype="multipart/form-data"> <!-- form Begin -->
                  <div class="form-group">
                       <label >Your Name</label> <input type="text" class="form-control" name="c_name" required>
                  </div>
                  <div class="form-group">
                       <label >Your Email</label> <input type="email" class="form-control" name="c_email" required>
                  </div>
                  <div class="form-group">
                       <label >Your Password</label> <input type="password" class="form-control" name="c_pass" required minlength="8">
                  </div>
              
                  <div class="form-group">
                       <label >Your City</label> <input type="text" class="form-control" name="c_city" required>
                  </div>
                  <div class="form-group">
                       <label >Your Contact</label> <input type="text" class="form-control" name="c_contact" required>
                  </div>
                  <div class="form-group">
                       <label >Your Address</label> <input type="text" class="form-control" name="c_address" required>
                  </div>
            
                  <div class="text-center">
                       <button type="submit" name="register" class="btn btn-primary">
                         <i class="fa fa-user-md"></i> Register
                       </button>
                  </div>
            </form><!-- form Finish -->
            </div><!-- box-header Finish -->
        </div><!-- box Finish -->
    </div><!-- col-md-9 Finish -->

    </div><!-- container Finish -->
</div><!-- #content Finish -->

<!--  FOOTER --->
<?php include("includes/footer.php") ?>
  <script src="js/jquery-331.min.js"></script>
 <script src="js/bootstrap-337.min.js"></script>
</body>
</html>

<?php 
if(isset($_POST['register'])){
    
    $c_name =htmlspecialchars($_POST['c_name']) ;
    $c_email = htmlspecialchars($_POST['c_email']);
    $c_pass= htmlspecialchars($_POST['c_pass']);
   
    $c_city = htmlspecialchars($_POST['c_city']);
    $c_contact = htmlspecialchars($_POST['c_contact']);
    $c_address = htmlspecialchars($_POST['c_address']);

  $customer_email = mysqli_real_escape_string($con,$_POST['c_email']);
        
   
    $get_emails = "select * from customers where customer_email='$customer_email'";
    
    $run_emails = mysqli_query($con,$get_emails);
    
    $count = mysqli_num_rows($run_emails);
    
    if($count!=0){
      $_SESSION['err'] = 'Email deja existe !';   
    }else{
        
        $insert_customer = "insert into customers (customer_name,customer_email,customer_pass,customer_city,customer_contact,customer_address,customer_ip) values ('$c_name','$c_email','$c_pass','$c_city','$c_contact','$c_address','$c_ip')";

    $run_customer = mysqli_query($con,$insert_customer);
    
    $sel_cart = "select * from cart where ip_add='$c_ip'";
    
    $run_cart = mysqli_query($con,$sel_cart);
    
    $check_cart = mysqli_num_rows($run_cart);
    
    if($check_cart>0){
        
        // If register have items in cart 
        
        $_SESSION['customer_email']=$c_email;
     
        echo "<script>window.open('checkout.php','_self')</script>";
        
    }else{
        
        // If register without items in cart 
        
        $_SESSION['customer_email']=$c_email;
        
      
        echo "<script>window.open('index.php','_self')</script>";
         
    }
    
}    
    }
?>