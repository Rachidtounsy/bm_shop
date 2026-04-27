<?php 
    
    if(!isset($_SESSION['admin_email'])){
        
        echo "<script>window.open('login.php','_self')</script>";
        
    }else{

?>

<div class="row"><!-- row 1 begin -->
    <div class="col-lg-12"><!-- col-lg-12 begin -->
        <ol class="breadcrumb"><!-- breadcrumb begin -->
            <li class="active"><!-- active begin -->
                
                <i class="fa fa-dashboard"></i> Dashboard /  Commentaires
                
            </li><!-- active finish -->
        </ol><!-- breadcrumb finish -->
    </div><!-- col-lg-12 finish -->
</div><!-- row 1 finish -->

<div class="row"><!-- row 2 begin -->
    <div class="col-lg-12"><!-- col-lg-12 begin -->
        <div class="panel panel-default"><!-- panel panel-default begin -->
            <div class="panel-heading"><!-- panel-heading begin -->
               <h3 class="panel-title"><!-- panel-title begin -->
               
                   <i class="fa fa-tags"></i>  View Commentaires
                
               </h3><!-- panel-title finish --> 
            </div><!-- panel-heading finish -->
            
            <div class="panel-body"><!-- panel-body begin -->
                <div class="table-responsive"><!-- table-responsive begin -->
                    <table class="table table-striped table-bordered table-hover"><!-- table table-striped table-bordered table-hover begin -->
                        
                        <thead><!-- thead begin -->
                            <tr><!-- tr begin -->
                                <th> Id: </th>
                                <th> Name: </th>
                               
                                <th> E-Mail: </th>
                                <th> Message: </th>
                              
                                <th> Display: </th>
                                <th> No Display: </th>
                                <th>delete</th>
                            </tr><!-- tr finish -->
                        </thead><!-- thead finish -->
                        
                        <tbody><!-- tbody begin -->
                            
                            <?php 
          
                                $i=0;
                            
                                $get_com = "select * from commentaires";
                                
                                $run_com = mysqli_query($con,$get_com);
          
                                while($row_com=mysqli_fetch_array($run_com)){
                                    
                                    $com_id = $row_com['commentaire_id'];
                                    
                                    $com_name =$row_com['commentaire_name'];
                                     
                                    $com_email = $row_com['commentaire_email'];
                                    $com_text = $row_com['commentaire_message'];
                                    $com_Afechage=$row_com['Affichage'];
                                                                                  
                                    $i++;
                            
                            ?>
                           
                            <tr><!-- tr begin -->
                                <td> <?php echo $i; ?> </td>
                                <td> <?php echo  $com_name; ?> </td>
                          
                                <td> <?php echo $com_email; ?> </td>
                                <td> <?php echo    $com_text; ?></td>
                             
                               <th> 
                                     
                                     <a href="index.php?Affichage=<?php echo $com_id; ?>">
                                     
                                        <i class="fa  fa-eye"></i> 
                                    
                                     </a> 
                                     
                                </td></th>
                                <td>
                                <a href="index.php?nonAffichage=<?php echo $com_id; ?>">
                                     
                                <i class="fa fa-eye-slash"></i>
                                 
                                  </a> 
                                
                                </td>
                                <td> 
                                     
                                     <a href="index.php?delete_commentaire=<?php echo $com_id; ?>">
                                     
                                        <i class="fa fa-trash-o"></i> 
                                    
                                     </a> 
                                     
                                </td>
                            </tr><!-- tr finish -->
                            
                            <?php } ?>
                            
                        </tbody><!-- tbody finish -->
                        
                    </table><!-- table table-striped table-bordered table-hover finish -->
                </div><!-- table-responsive finish -->
            </div><!-- panel-body finish -->
            
        </div><!-- panel panel-default finish -->
    </div><!-- col-lg-12 finish -->
</div><!-- row 2 finish -->

<?php } ?>