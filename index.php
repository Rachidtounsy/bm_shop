<?php 
$active='Home';
 include ("includes/header.php");

?>

<!-------------------------------  container  Begin --------------------------------->
<div class="container" id="slider">
        <div class="col-md-12">
        <div class="carousel slide" id="myCarousel" data-ride="carousel">
        <ol class="carousel-indicators">
            <li class="active" data-target="#myCarousel" data-slide-to="0"></li>
            <li data-target="#myCarousel" data-slide-to="1"></li>
            <li data-target="#myCarousel" data-slide-to="2"></li>
            <li data-target="#myCarousel" data-slide-to="3"></li>
        </ol>
        <div class="carousel-inner">
          <?php 
           $get_slides= "SELECT * from slider LIMIT 0,1";
           $run_slides=mysqli_query($con,$get_slides);
           while($row_slides=mysqli_fetch_array($run_slides))
           {
               $slide_name=$row_slides['slide_name'];
               $slide_image=$row_slides['slide_image'];
               $slide_url = $row_slides['slide_url'];
               echo "
               <div class='item active'>               
               <a href='$slide_url'>
                 <img src='admin_area/slides_images/$slide_image'>
               </a>     
           </div>
               ";
           }
           $get_slides= "SELECT * from slider LIMIT 1,3";
           $run_slides=mysqli_query($con,$get_slides);
           while($row_slides=mysqli_fetch_array($run_slides))
           {
               $slide_name=$row_slides['slide_name'];
               $slide_image=$row_slides['slide_image'];
               $slide_url = $row_slides['slide_url'];
                 echo "       
               <div class='item'>
                   <a href='$slide_url'>
                        <img src='admin_area/slides_images/$slide_image'>
                   </a>  
               </div> 
               ";
           }
          ?>
        </div>
        <a href="#myCarousel" class="left carousel-control" data-slide="prev">
                  <span class="glyphicon glyphicon-chevron-left"></span>
                  <span class="sr-only">Previous</span>
        </a>
        <a href="#myCarousel" class="right carousel-control" data-slide="next">
                  <span class="glyphicon glyphicon-chevron-right"></span>
                  <span class="sr-only">Next</span>
        </a>
        </div>
        </div>
</div>
<!-----------------------------------  container  Finish ------------------------------------>
  <!----------------------------------  #advantages  Begin ------------------------------->
<div  id="advantages"> 
  <div class="container"> 
      <div class="same-height-row">       
        <div class="col-sm-6">                         
            <div class="box same-height">
                  <div class="icon"> 
                      <i class="fa fa-heart"></i>
                   </div> <!--  icon Finish --->
                        <h3><a href="#">Meilleure offre</a></h3>
                        <p>
                        Vous offrir les meilleurs produits.</p>
              </div>
                </div>
                <div class="col-sm-6">           
                    <div class="box same-height">
                        <div class="icon">  
                          <i class="fa fa-tag"></i>
                        </div> 
                        <h3><a href="#">Meilleurs prix</a></h3>
                        <p>Les produits à des prix très avantageux conviennent à tous .  </p>
                    </div>
                </div>
              
            </div>
      </div>
</div>
<!------------------------------  #advantages  Finish --------------------------------->

 <!---   Nos derniers produits Begin   -->         
<div class="container">
   <div class="title-box">
        <h2>  Nos derniers produits</h2>
   </div>
</div>
 <!---   Nos derniers produits Finish   -->  


 <!-- #content Poduits  Begin -->
<div id="content" class="container">
    <div class="row">
    <?php        
           getPro();       
    ?>
  </div>

</div>
<!-- #content Poduits Finish -->





<!------------------------------------ FOOTER ----------------------------------------->

  <?php include("includes/footer.php") ?>

  
  <!------------------------------------------------------------------------------>
  <script src="js/jquery-331.min.js"></script>
 <script src="js/bootstrap-337.min.js"></script>
</body>
</html>