<?php 
    if(!isset($_SESSION['admin_email'])){      
        echo "<script>window.open('login.php','_self')</script>";     
    }else{
?>
<?php 
    if(isset($_GET['Salutation'])){
    $edit_Salutation = "select * from salutations ";
    $run_edit_Salutation = mysqli_query($con,$edit_Salutation);
    $row_edit_Salutation = mysqli_fetch_array($run_edit_Salutation);
    $Salutation_id =  $row_edit_Salutation['salutation_id'];  
    $Salutation_text = $row_edit_Salutation['salutation_text'];    
    }
?>
<div class="row"><!-- row 1 begin -->
    <div class="col-lg-12"><!-- col-lg-12 begin -->
        <ol class="breadcrumb"><!-- breadcrumb begin -->
            <li>
                
                <i class="fa fa-dashboard"></i> Dashboard / Edit Salutation
                
            </li>
        </ol><!-- breadcrumb finish -->
    </div><!-- col-lg-12 finish -->
    <form action="" class="form-horizontal" method="post"><!-- form-horizontal begin -->
                    <div class="form-group">
                        <label for="" class="control-label col-md-3">
                            Salutation Text /Reductions
                        </label>
                        <div class="col-md-6">
                            <input value=" <?php echo  $Salutation_text; ?> " name="Salutation_text" type="text" class="form-control" required>
                        </div>  
                    </div>     
                    <div class="form-group text-center">
                    <label class="col-md-3 control-label"></label> 
                        <div class="col-md-6 " >     
                            <input value="Update Salutation" name="update_Salutation" type="submit" class="form-control btn btn-primary">
                        </div>
                    </div><!-- form-group finish -->
                </form><!-- form-horizontal finish -->
</div><!-- row 1 finish -->

<?php  

    if(isset($_POST['update_Salutation'])){    
        $Salutation_text = $_POST['Salutation_text'];     
        $update_Salutation = "update salutations set Salutation_text=' $Salutation_text'";       
        $run_update_Salutation = mysqli_query($con,$update_Salutation );       
        if($run_update_Salutation){          
            echo "<script>window.open('index.php?Salutation','_self')</script>";           
        }       
    }
?>
<?php } ?>