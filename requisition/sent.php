<?php  require_once '../private/initialize.php'; 

Kwed::require_login();

 ?>

<h1 class="fbbk"></h1>

<table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
    <caption style="caption-side: top;" class="h5 font-weight-bolder text-info">All Requisition <?php print $_SESSION['serial'] ?></caption>
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Name</th>
      <th scope="col">QTY</th>
      <th scope="col">&nbsp;</th>
    </tr>
  </thead>
  <tbody>


<?php

$args = $_GET;

// print_r($args);

// die();

$j = 1;

 foreach (TempReq::find_by_serial_all($args['track_no']) as $key): 

$product = Shop::find_by_idnumb($key->product_id); 

$find_store = Store::find_by_idnumb($product->id_number);
	?>
	
                  <tr>
                    <td scope="row"><?php print $j++ ?></td>
                    <td><?php print Kwed::f($find_store->name) ?></td>
                    <td>

                        <div class="form-group">
						    <select id="<?php print Kwed::h($product->id_number) ?>" class="form-control change_qty" id="" style="max-width: 70px;">
						      <?php for ($i=1; $i <= 200 ; $i++): ?>
							
							<option <?php if ($i == $key->qty_requested): ?>
								
								selected
							<?php endif ?>><?php print $i; ?></option>

						     <?php endfor; ?>
						    </select>
						  </div>
                    </td>
                    <td>
                      <a id="<?php print Kwed::h($key->id) ?>" href="javascript:void(0)" class="text-danger mdi mdi-delete delete_btn"></a>
                    </td>
                  </tr>

<?php endforeach ?>	   

  </tbody>

</table>
<a href="confirm" class="btn btn-danger p-3">Confirm (<?php print $_SESSION['serial'] ?>)</a>
<script type="text/javascript">
	

$(".change_qty").change(function() {
  
  var val = $(this).val();

 var id = $(this).attr('id');

 var track_no = "<?php print $_SESSION['serial'] ?>";
  
  // alert(id);

$.post({
    url: "update.php",

    data:{id:id,track_no:track_no,val:val},    

    success:function(data) {
      $(".fbbk").html(data)
      clearInterval(interval);
    }
  })

})

$(".delete_btn").click(function() {
  
var id = $(this).attr('id');

// alert(id);

$.post({
    url: "delete.php",

    data:{id:id},    

    success:function(data) {
      $(".fbbk").html(data)
    }
  })

})

</script>                        
