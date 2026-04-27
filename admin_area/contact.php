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
               
                   <i class="fa fa-tags"></i>  View Contact Us
                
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
                                <th> Subject: </th>
                                <th> Message: </th>
                              
                               
                            </tr><!-- tr finish -->
                        </thead><!-- thead finish -->
                        
                        <tbody><!-- tbody begin -->
                            
                            <?php 
               
    
                                $i=0;
                            
                                $get_com_us = "select * from contact";
                                
                                $run_com_us = mysqli_query($con,$get_com_us);
          
                                while($row_com_us=mysqli_fetch_array($run_com_us)){
                                    
                                    $com_id_us=$row_com_us['Contact_id'];
                                    $com_us_name =$row_com_us['Contact_Name_us'];
                                     
                                    $com_us_email = $row_com_us['Contact_Email_us'];
                                    $com_sub_text = $row_com_us['Contact_Subject_us'];
                                    $com_us_text = $row_com_us['Contact_Message_us'];
                                                                               
                                    $i++;
                            
                            ?>
                            
                            <tr><!-- tr begin -->
                                <td> <?php echo $i; ?> </td>
                                <td> <?php echo    $com_us_name; ?> </td>
                          
                                <td> <?php echo    $com_us_email; ?> </td>
                                <td> <?php echo    $com_sub_text; ?></td>
                                <td> <?php echo    $com_us_text; ?></td>
                               
                                <td> 
                                     
                                     <a href="index.php?delete_com_us_name=<?php echo $com_id_us; ?>">
                                     
                                        <i class="fa fa-trash-o"></i> Delete
                                    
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