<?php 

    session_start();
    include("includes/db.php");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BM-Shop Admin Area</title>
    <link rel="stylesheet" href="css/bootstrap-337.min.css">
    <link rel="stylesheet" href="font-awsome/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/login.css">
    <link rel="SHORTCUT ICON" href="admin_images/ecom-bmShop-logo.ico"/>
</head>
<body style="background-image: url('background.JPG');">
    



   <div class="loginbox">

    <form  class="form" action="" class="form-login" method="post">
        <img src="avatar.png" alt="" id="avatar">
        <h1>Login</h1>
        <input type="text" name="admin_email"  placeholder="Email Address" class="input1 form-control">
        <input type="password" name="admin_pass"  placeholder="Login Password" class="input2 form-control">
       
        <button type="submit" class="submit-btn" name="admin_login">
               
               Login
               
           </button>
    </form>
 </div>


</body>
</html>


<?php 

    if(isset($_POST['admin_login'])){
        
        $admin_email = mysqli_real_escape_string($con,$_POST['admin_email']);
        
        $admin_pass = mysqli_real_escape_string($con,$_POST['admin_pass']);
        
        $get_admin = "select * from admins where admin_email='$admin_email' AND admin_pass='$admin_pass'";
        
        $run_admin = mysqli_query($con,$get_admin);
        
        $count = mysqli_num_rows($run_admin);
        
        if($count==1){
            
            $_SESSION['admin_email']=$admin_email;
            
          
            echo "<script>window.open('index.php?dashboard','_self')</script>";
            
        }else{
            echo "<h1  style='margin:50px;padding:5px;background:red;position:absolute;top:70%;left:27% ;font-size:40px;'> Email or Password is Wrong </h1>";
          
           // echo "<script>alert('Email or Password is Wrong !')</script>";
            
        }
        
    }

?>