<?php  require_once '../private/initialize.php';  ?>

<?php Kwed::require_login();?>

<?php

$val = $_GET['val'] ?? '';

if ($val == ''):?>
    <!-- <h3 class="text-info">Please enter a product name.</h3> -->
<?php

die();

endif;

$mysqli = new mysqli("localhost","secretlo_lateef","9FS37p5n#YFr@u",STORE_DB);

// Check connection
if ($mysqli -> connect_errno) {
  echo "Failed to connect to MySQL: " . $mysqli -> connect_error;
  exit();
}

$sql = "SELECT * FROM store ";

$sql .="WHERE name LIKE '%".Kwed::e($val)."%' ";

$sql .="OR id_number LIKE '%".Kwed::e($val)."%' ";

// print  $sql;

$result = $mysqli->query($sql);

if ($result->num_rows >= 1): ?>

<table class="table table-bordered">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Product</th>
      <th scope="col">Category</th>
      <!-- <th scope="col">Stock IN</th> -->
      <th scope="col">&nbsp;</th>
    </tr>
  </thead>
  <tbody>
<?php 

$i = 1;

while ($row = $result->fetch_assoc()):
  $category = Category::find_by_id($row['cat_id']);
  $sub_category = SubCategory::find_by_id($row['subcat_id']); ?>

    <tr>
      <th scope="row"><?php print $i++; ?></th>
      <td><?php print Kwed::h($row['name']) ?></td>
      <td><?php print Kwed::h($category->name . " - ".$sub_category->name) ?></td>
      <!-- <td><?php //print Kwed::h($row['stock_in']) ?></td> -->
      <td>
        <a id="<?php print Kwed::h($row['id_number']) ?>" class="btn btn-danger product_id" href="javascript:void(0)">Request</a>
      </td>
    </tr>  



<?php endwhile; ?>

  </tbody>
</table>

<?php else:?>

<h1>No Product found</h1>

<?php endif;?>


<script>

    $(".product_id").click(function() {
        
        let val = $(this).attr('id');

        $.post({
            url: "add.php",
            data:{val:val},
            success:function(data) {

            $(".sent").html(data);



        }
        }) 
    })

</script>
