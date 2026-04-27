
<?php 
    if(isset($_GET['Affichage']))
    {
        $id=$_GET['Affichage'];
        $update_com_aff = "update commentaires set Affichage='1' where commentaire_id='$id'";
        $run_com_aff = mysqli_query($con,$update_com_aff);
        if($run_com_aff){
            echo "<script>window.open('index.php?commentaires','_self')</script>";
        }
    }
?>