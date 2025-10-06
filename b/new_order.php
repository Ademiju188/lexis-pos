<?php
/*This website was developed by Kwed.
Contact Info are as following.
Facebook kwedbh
Email: kwedng@gmail.com
Phone 09078728644 (Call and text Only)
Whatsapp 08106164751.
*/
 require '../private/initialize.php';

 Mike::require_login();

 Mike::is_barman();

 $sql = "SELECT * FROM temp_transactions ";
 $sql .="WHERE sent = '1' ";
 $sql .="AND (seen = '0' ";
 $sql .="AND served = '0' ) ";
 $sql .= "ORDER BY id DESC ";
 // print $sql;
$result = mysqli_query($db,$sql);

 if (mysqli_num_rows($result) >=1 ):
  while ($row = mysqli_fetch_assoc($result)):
    $full_name = Admin::find_by_id($row['sold_by']);
    $product = Store::find_by_idnumb($row['product_id']);
    $category = Category::find_by_id($product->cat_id);
    $sub_category = SubCategory::find_by_id($product->subcat_id);

    if (( $sub_category->name == "WHISKEY")  || ($sub_category->name == "Hennessy VS small") || ($sub_category->name == "COCKTAIL") || ($sub_category->name == "SPIRIT") || ($sub_category->name == "WINE") || ($sub_category->name == "FOODS") ) {continue;}


    ?>
     <tr>
      <th class="text-center" scope="row"><button type="submit" class="btn btn-danger seen" id="<?php print Mike::h($row['id']) ?>">Seen</button></th>
      <th class="text-center" scope="row"><?php print Mike::h($full_name->username) ?></th>
      <td class="text-center"><?php print Mike::h($row['table_no']) ?></td>
      <td class="text-center"><?php print Mike::h($product->name) ?></td>
      <td class="text-center"><?php print Mike::h($row['qty_sold']) ?></td>
      <td class="text-center"><?php print NAIRA. Mike::h(number_format($row['total_amount'],2)) ?></td>
      <td class="text-center"><?php print Mike::h($row['time_only']) ?></td>
    </tr>

<?php
  endwhile;
  ?>


<?php


  // $sql = "SELECT * FROM temp_transactions WHERE date ='".$date_only."' ";
  // $sql .= "AND order_sent = '1' ";
  // $sql .= "AND alarm = '0' ";

  // // print $sql;
  // $result = $db->query($sql);

  //if ($result->num_rows >= 1):?>

<!--   <script type="text/javascript">

  var obj = document.createElement("audio");
  obj.src = "<?php //print Mike::url_for("/w/alarm.mp3") ?>";
  obj.volume = 1;
  obj.autoPlay = false;
  obj.preLoad = true;
  obj.controls = true;
  obj.play();
</script>   -->

  <?php

  // $sql = "UPDATE temp_transactions SET alarm = '1' ";
  // $sql .= "WHERE sent = '1' ";
  // $sql .= "AND date = '".$date_only."' ";
  // $sql .= "AND alarm = '0' ";

  // // print $sql;
  // $db->query($sql);

endif;   ?>

<?php
  //endif; ?>


  <script type="text/javascript">
      function load_not_seen() {
            $.get({
        url: "new_order.php",
        success:function(data) {
          $(".new_order").html(data)
        }
      })
    }

        $(".seen").click(function(e) {
          e.preventDefault();
        var seen_report = $(this).attr('id');
       $(seen_report).fadeOut("fast");
       $.post({
        url:"update_seen.php",
        data: {'seen_report':seen_report},
        success: function(data) {
          // $(".sssss").text(data)
          load_not_seen();
        }
       })
     })
 </script>
