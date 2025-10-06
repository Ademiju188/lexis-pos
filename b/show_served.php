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

 $sql = "SELECT * FROM temp_transactions ";
 $sql .="WHERE served = '1' ";
 $sql .= "ORDER BY id DESC ";
 // print $sql;
 // die();
$result = mysqli_query($db,$sql);

 if (mysqli_num_rows($result) >= 1):
  while ($row = mysqli_fetch_assoc($result)):
    $full_name = Admin::find_by_id($row['sold_by']);
    $product = Store::find_by_idnumb($row['product_id']);
    $category = Category::find_by_id($product->cat_id);
    $sub_category = SubCategory::find_by_id($product->subcat_id);

        if (( $sub_category->name == "WHISKEY")  || ($sub_category->name == "Hennessy VS small") || ($sub_category->name == "COCKTAIL") || ($sub_category->name == "SPIRIT") || ($sub_category->name == "WINE") || ($sub_category->name == "FOODS") ) {continue;}



    ?>
 		 <tr>
      <th class="text-center" scope="row"><?php print Mike::h($full_name->username) ?></th>
      <td class="text-center"><?php print Mike::h($row['table_no']) ?></td>
      <td class="text-center"><?php print Mike::h($product->name) ?></td>
      <td class="text-center"><?php print Mike::h($row['qty_sold']) ?></td>
      <td class="text-center"><?php print NAIRA. Mike::h(number_format($row['total_amount'],2)) ?></td>
      <td class="text-center"><?php print Mike::h($row['time_only']) ?></td>

    </tr>

<?php
 	endwhile;
 	endif; ?>

 	<script type="text/javascript">
      function show_all_served() {
            $.get({
        url: "show_served.php",
        success:function(data) {
          // $(".sssss").text(data)
          $(".show_all").html(data)
        }
      })
    }
 </script>
