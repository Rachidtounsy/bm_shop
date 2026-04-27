<?php 
    
    if(!isset($_SESSION['admin_email'])){
        
        echo "<script>window.open('login.php','_self')</script>";
        
    }else{

?>

<?php 

    if(isset($_GET['delete_com_us_name'])){
        
        $delete_com_us_name = $_GET['delete_com_us_name'];
        $delete_com_us = "delete from Contact where Contact_id=' $delete_com_us_name'";
        
        $run_delete_com_us = mysqli_query($con,$delete_com_us);
        
        if($run_delete_com_us){
            
            
            echo "<script>window.open('index.php?contact','_self')</script>";
            
        }
        
    }

?>




<?php } ?>