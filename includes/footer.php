
<?php

$comment = "SELECT * FROM commentaires  WHERE Affichage='1' ORDER BY commentaire_id DESC LIMIT 0,10 ";

$run_comment  = mysqli_query($db,$comment);


$comment_text=array();
while($row_com_aff=mysqli_fetch_array($run_comment)){
   
    $name=  $row_com_aff['commentaire_name'];

   $text= $row_com_aff['commentaire_message'];
   $a= '    '.'<span style="color:#C4433D;" >'. strtoupper($name)  . '</span>   : '. $text .'     ';
    //  array_push($comment_text,$row_com_aff['commentaire_name']);
    //  array_push($comment_text,' :');
     array_push($comment_text,$a);
} ?>
<style>
        #comments{
            position: relative;
            right: 0%;
            bottom: 10%;
            padding: 3px 10px 3px 10px ;
            animation: spin  30s  0s infinite linear ;
            font-size: 20px;
            display: flex;
            white-space: nowrap;
            flex-direction: row;
            justify-content: space-between;
        }
        .comm{
            white-space: nowrap;
            overflow: visible;
            padding: 0 100px;
        }
        @keyframes spin{
            0%{
                right:-10%;
               
            }
            100%{
                right: 100%;
                
            }
        }
    </style>
<div class="bg-success text-center">
<div class="row text-center" id="comments">
 <?php
foreach ($comment_text as $item){
    //echo " <div class='comm text-center col-sm-6'> ". substr($item,0,60) ."</div>";
    echo " <div class='comm text-center col-sm-6' style='padding: 3px 10px 3px 10px ;'> ". $item ."</div>";
}
?>
</div>
</div>
<div id="footer" class="bg-light">  <!-- #footer Brgin --> 
    <div class="container"> <!-- container Brgin --> 
        <div class="row"> <!-- row Brgin --> 
            <div class="col-sm-3 "> <!--col-sm-6  Brgin --> 
            <h4>Des pages </h4>
                 <ul><!--ul Begin -->
                   <li><a href="cart.php">Shopping Cart</a> </li>
                   <li><a href="contact.php">Contact Us</a></li>
                   <li><a href="shop.php">Shop</a></li>
                   <li><a href="customer/my_account.php">My Account</a></li>
                 </ul>  <!-- ul Finish -->
                 <hr>
                 <h4>User Section  </h4>


              <ul><!--ul Begin -->
                  
              <?php 
                           
                           if(!isset($_SESSION['customer_email'])){
                               
                               echo"<a href='checkout.php'> Login </a>";
                               
                           }else{
                               
                              echo"<a href='customer/my_account.php?my_orders'>My Account</a>"; 
                               
                           }
                           
                           ?>
                  <li><a href="customer_register.php">Register</a></li>
              </ul> <!-- ul Finish -->

        <hr class="hidden-md hidden-lg hidden-sm">

            </div> <!--col-sm-6  Finish --> 

            <div class="col-sm-3 "><!--  com-sm-6  Begin -->
            
                   <h4>Top Products Categories </h4>
                
                       <ul><!--ul Begin -->
                       <?php 
                    $con=mysqli_connect("localhost","root","","bm_shop");
                    $get_p_cats = "select * from product_categories";
                
                    $run_p_cats = mysqli_query($con,$get_p_cats);
                
                    while($row_p_cats=mysqli_fetch_array($run_p_cats)){
                        
                        $p_cat_id = $row_p_cats['p_cat_id'];
                        
                        $p_cat_title = $row_p_cats['p_cat_title'];
                        
                        echo "
                        
                            <li>
                            
                                <a href='shop.php?p_cat=$p_cat_id'>
                                
                                    $p_cat_title
                                
                                </a>
                            
                            </li>
                        
                        ";
                        
                    }
                
                ?>
                       </ul> <!-- ul Finish -->

                       <hr class="hidden-md hidden-lg">
            </div> <!--  com-sm-6  Finish -->

            <div class="col-sm-4 "><!--  com-sm-6  Begin -->
                    <h4>Post a comment</h4>
                    <form method="post" action="" ><!-- form Begin -->
                     <div class="form-group">
                   
                     </div>
                    <div class="form-group"><!-- form-group Begin --> 
                    <label> Name </label>                   
                    <input name="com_name" id="com_name" type="text" class="form-control" required>                    
                    <label> Email </label>                   
                    <input name="com_email" id="com_email" type="email" class="form-control" placeholder="exemple@gmail.com" required>                   
                    </div><!-- form-group Finish -->
                    <div class="form-group"><!-- form-group Begin -->                   
                    <label> commentaire </label>                   
                    <textarea name="com_text" id="com_text" class="form-control" cols="30" rows="2" required></textarea>                
                    </div><!-- form-group Finish -->
                   
                   
          <p class="text-center" onclick="Verifier()">
                    <button name="btn_comment"  class="btn btn-dark" onclick="Virification_com()">
              <i class="fa fa-comment-o"></i> Poster mon Commentaire 
              
               </button>
              </p>
                 
                </form>
            </div><!--  col-sm-4  Finish -->
            <div class="col-sm-2" style="display:flex; flex-direction:column;">
            <h4>Keep In Touch</h4>
   
            <div class="social" style="display:flex; flex-direction:column;align-items:center">
            <a href="#" style="margin:20px;" class="mb-2"><i class="fa fa-facebook"></i></a>
            <a href="#" style="margin:20px;"class="mb-2"><i class="fa fa-twitter"></i></a>
            <a href="#" style="margin:10px;"class="mb-2"><i class="fa fa-instagram"></i></a>
     
                </div>
            </div>
            
        </div> <!-- row Finish -->
    </div> <!-- container Finish --> 
</div>   <!-- #footer Finish --> 


<div id="copyright"> <!--  #copyrights  Begin -->

  <div class="container"> <!--container  Begin -->
        <div class="col-md-6"> <!--col-md-6   Begin -->
               <p class="pull-left">&copy; 2021  BM-Shop Store All Rights Reserve </p>
         </div><!--col-md-6   Finish -->
         <div class="col-md-6"> <!--col-md-6   Begin -->
                     <p class="pull-right"> <a href="https://rachidtounsy-aa46b.web.app/" target="_blank">Rachid Tounsy</a></p>
         </div><!--col-md-6   Finish -->
   </div><!--container  Finish -->
</div><!--  #copyrights container Finish -->


<?php 
if(isset($_POST['btn_comment'])){
    $com_name = htmlspecialchars($_POST['com_name']) ;
    $com_email = htmlspecialchars($_POST['com_email']);
    $com_text= htmlspecialchars($_POST['com_text']);
    $insert_Commentaire = "insert into commentaires (commentaire_name,commentaire_email,commentaire_message) values (' $com_name','$com_email',' $com_text')";
    $run_customer = mysqli_query($con,$insert_Commentaire);
    unset($_POST['btn_comment']);
 
    echo "<script>window.open('index.php','_self')</script>";
}

?>