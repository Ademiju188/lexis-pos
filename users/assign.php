<?php  require_once '../private/initialize.php';  ?>

<?php

 $id = $_GET['id'];

 $find_admin = Admin::find_by_id($id);

$query = "SELECT * FROM customers_table ";
$query .= "WHERE assigned_to = 'Nobody' ";
// $query .= " ORDER BY product_name ASC ";
// print $query;
$result = mysqli_query($db, $query);
?>

<?php Kwed::require_login(); ?>

<?php Role::allow('create_user');?>

<?php require_once SHARED_PATH.'/general_header.php'; ?>

<?php require_once SHARED_PATH.'/table_header.php'; ?>
            <!-- Left Sidebar End -->

            <!-- ============================================================== -->
            <!-- Start right Content here -->
            <!-- ============================================================== -->
            <div class="content-page">
                <!-- Start content -->
                <div class="content">
                    <div class="container-fluid">

                        <div class="row">
                            <div class="col-sm-12">
                                <div class="page-title-box">
                                    <h4 class="page-title">Assign Table
</h4>
                                </div>
                            </div>
                        </div>
                        <!-- end row -->

                        <div class="row">
                            <div class="col-12">
                                <div class="card m-b-20">
                                    <div class="card-body">
     
<h3 class="box-title">Assign Table For <?php  print Kwed::h($find_admin->username) ?> </h3>                
                <div class="table-responsive mb-4">
                    <span class="tbl" id="<?php print Kwed::h($find_admin->username); ?>"></span>
                    <table id="html5-extension" class="table table-striped table-bordered table-hover" style="width:100%">
                
                 <button type="button" name="btn_assign" id="btn_assign" class="btn btn-success">Assign</button>

                 <br>                                        
            <thead>
                <br>
                <tr>
                    <th>
            &nbsp;                       

                    </th>
                    <th>Table NO</th>
                </tr>
            </thead>
            <tbody>
                       
                       <span id="fdbk"></span>   
<?php

    $i = 1;

 while($assign = mysqli_fetch_assoc($result)):?>
    
    <tr id="<?php echo $assign["id"]; ?>">
        <td>

        <label class="">
  <input type="checkbox" name="customer_id[]" class="delete_customer checkall_inpt" value="<?php echo $assign["id"]; ?>" />
</label>
                
        </td>
        <td><?php print Kwed::h($assign['table_no']) ?></td>      
    </tr>


<?php endwhile; ?>
                                               

                                        </tbody>
                                    </table>                                                                      

                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div> <!-- end row -->
        

                    </div> <!-- container-fluid -->

                </div> <!-- content -->

<?php require_once SHARED_PATH.'/general_footer.php'; ?>
<?php require_once SHARED_PATH.'/table_footer.php'; ?>

<script>
$(document).ready(function(){
 
 $('#btn_assign').click(function(){
  var username = $(".tbl").attr('id');
  
  if(confirm("Are you sure you want to assign this?"))
  {
   var id = [];
   
   $(':checkbox:checked').each(function(i){
    id[i] = $(this).val();
   });
   
   if(id.length === 0) //tell you if the array is empty
   {
    alert("Please Select atleast one checkbox");
   }
   else
   {
    $.ajax({
     url:'assign_ajax.php?id='+username,
     method:'POST',
     data:{id:id,username:username},
     success:function(data)
     {
      for(var i=0; i<id.length; i++)
      {
       $('tr#'+id[i]+'').css('background-color', '#ccc');
       $('tr#'+id[i]+'').fadeOut('slow');
      }
      $("#fdbk").text(data)
      window.location.href = "<?php print Kwed::url_for("/users/") ?>";
     }
     
    });
   }
   
  }
  else
  {
   return false;
  }
 });
 
});
</script>
