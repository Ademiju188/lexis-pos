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

 $sql = "SELECT * FROM auth ";
 $sql .="WHERE received = '0' ";
 $sql .="AND sub_category NOT IN('WHISKEY','Hennessy VS small','COCKTAIL','SPIRIT','WINE','FOODS') ";

 $sql .= "ORDER BY id DESC ";

 // print $sql;
 // die();
$result = mysqli_query($db,$sql);

 if (mysqli_num_rows($result)):
 	while ($row = mysqli_fetch_assoc($result)):
    $user_id = Admin::find_by_id($row['user_id']);
    $product_id =  Store::find_by_idnumb($row['product_id']);
    ?>
 		 <tr>
      <th class="text-center" scope="row"><button type="submit" class="btn btn-info auth" id="<?php print $row['id'] ?>">Auth</button></th>
      <th class="text-center" scope="row"><?php print Mike::f($user_id->username) ?></th>
      <th class="text-center" scope="row"><?php print Mike::f($product_id->name) ?></th>
      <td class="text-center"><?php print $row['qty'] ?></td>
      <td class="text-center"><?php print date("F j, Y, g:i a",strtotime($row['date_only']." ".$row['time_only'])) ?></td>    </tr>

<?php
 	endwhile;
 	endif; ?>

 	<script type="text/javascript">
      function load_auth() {
            $.get({
        url: "auth_product.php",
        success:function(data) {
          $(".auth_product").html(data)
        }
      })
    }
   // $(function() {
    //load_not_seen();
     // setInterval(function() {
     //  load_not_seen();
     // },60000)
   // })

        $(".auth").click(function(e) {
          e.preventDefault();
        var seen_report = $(this).attr('id');
       $(seen_report).fadeOut("fast");
       $.post({
        url:"update_auth.php",
        data: {'seen_report':seen_report},
        success: function() {
          load_auth();
        }
       })
     })
 </script>
