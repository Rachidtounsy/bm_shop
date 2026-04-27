<?php 
    
    if(!isset($_SESSION['admin_email'])){
        
        echo "<script>window.open('login.php','_self')</script>";
        
    }else{

?>

<?php 

    if(isset($_GET['delete_commentaire'])){
        
        $delete_commentaire = $_GET['delete_commentaire'];
        $delete_com = "delete from commentaires where commentaire_id='$delete_commentaire'";
        
        $run_delete_com = mysqli_query($con,$delete_com);
        
        if($run_delete_com){
            
            
            echo "<script>window.open('index.php?commentaires','_self')</script>";
            
        }
        
    }

?>




<?php } ?>