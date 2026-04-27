<?php 

 include ("includes/header.php");

?>
<?php 

if(isset($_POST['search']))
{
    $user_query=trim($_POST['user_query']);
 
    $get_products_search = "SELECT * FROM products WHERE product_title='$user_query' OR  product_Keywords='$user_query' ";
 
    $run_products_search = mysqli_query($db,$get_products_search);
    $count_items = mysqli_num_rows($run_products_search);
   ?>
    <style>
        #ser{
              text-align: center;
              width: 100%;
              
              vertical-align: middle;
              align-items: center;
        }
        #fa 
        {
            font-size: 150px;
          
            
        }

    </style>
    <?php
    if($count_items !=0)
    {
  echo "<div style='height:60px;margin-bottom:10px;' class='bg-success'> <h1 id='ser'>Search  Results  $count_items Products</h1></div> ";
    }
    else
    {
        echo "<div style='height:60px;margin-bottom:10px;' class='bg-success'> <h1 id='ser'>No products Found</h1></div>
        <div class='text-center text-danger'> <i class='fa fa-frown-o' id='fa'></i>
        </div> ";
        
    }

    while($row_products_search=mysqli_fetch_array($run_products_search)){
        
        $pro_id = $row_products_search['product_id'];
        
        $pro_title = $row_products_search['product_title'];
        
        $pro_price = $row_products_search['product_price'];
        
        $pro_img1 = $row_products_search['product_img1'];
       
        echo "
        
<div class='col-md-4 col-sm-6 single' style='height:457px;margin-left:40px;'>
        
        <div class='product'>
        
            <a href='details.php?pro_id=$pro_id'>
            
                <img style=' height:200px;' class='img-responsive' src='admin_area/product_images/$pro_img1'>
            
            </a>
            
            <div class='text'>
            
                <h3>
        
                    <a href='details.php?pro_id=$pro_id'>

                        $pro_title

                    </a>
                
                </h3>
                
                <p class='price text-center' style='font-size:24px'>
                
                     $pro_price DH
                
                </p>
                
                <p class='button'>
                
                    <a class='btn btn-default' href='details.php?pro_id=$pro_id'>

                        View Details

                    </a>
                
                    <a class='btn btn-primary' href='details.php?pro_id=$pro_id'>

                        <i class='fa fa-shopping-cart'></i> Add to Cart

                    </a>
                
                </p>
            
            </div>
        
        </div>
    
    </div>
          
    ";
}
  
}
    
    

?>






<!------------------------------------ FOOTER ----------------------------------------->
 <div style="position:absolute;top:100%;">

<?php include("includes/footer.php") ?>
</div> 
  

  
  <!------------------------------------------------------------------------------>
  <script src="js/jquery-331.min.js"></script>
 <script src="js/bootstrap-337.min.js"></script>
</body>
</html>