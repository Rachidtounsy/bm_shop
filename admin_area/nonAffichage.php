<?php
 if(isset($_GET['nonAffichage']))
 {
     $id=$_GET['nonAffichage'];
     $update_com_aff = "update commentaires set Affichage='0' where commentaire_id='$id'";
     $run_com_aff = mysqli_query($con,$update_com_aff);
     if($run_com_aff){
         echo "<script>window.open('index.php?commentaires','_self')</script>";
     }
 }

            

?>