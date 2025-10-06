 </div>
    
  <footer class="footer_login">
<div class="container-fluid" style="background:#3c8dbc;">
  <div class="container">
</div>
<p class="text-white text-center">Copyright © <?php print date("Y") ?> <?php print $siteinfo->company_name; ?></p>
<br>
</div>
</footer>

<!-- Modal -->
<div id="cart">
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <span class="modal-title" id="exampleModalLabel">
          <h6 class="mb-2">Dinning Area &raquo; New Order</h6>
          <span class="d-block">Customer <?php print Kwed::h($table) ?></span>
        </span>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div id="cart">
          <div class="table-responsive" id="order_table">
            <table class="table">
  <?php 
    if (!empty($_SESSION['shopping_cart'])){
      $total = 0;
      foreach ($_SESSION['shopping_cart'] as $key => $value){


  ?> 
 <tbody>
    <tr>
      <th scope="row"><?php print Kwed::h($value['product_name']) ?></th>
      <td><?php print Kwed::h($value['product_quantity']) ?></td>
      <td><?php print Kwed::h(NAIRA) ?><?php print $value['product_price'] ?></td>
      <td><?php print Kwed::h(NAIRA) ?><?php print number_format($value['product_quantity'] * $value['product_price'],2) ?></td>
      <td><button name="delete" class="delete btn btn-danger" id="<?php print $value['product_id'] ?>">Remove</button></td>
    </tr>

  <?php
  $total = $total + ($value["product_quantity"] * $value["product_price"]);
      }?>

<tr>
  <td colspan="3">Total</td>
  <td colspan="3" align="right"><?php print Kwed::h(NAIRA) ?><?php print number_format($total,2) ?></td>
  <td></td>
</tr>
  <tr>  
    <td colspan="5" align="center">  
      <form method="post" action="<?php ?>">  
        <input type="submit" name="place_order" class="btn btn-warning" value="Confirm Orderr" />  
                                              </form>  
                                         </td>  
                                    </tr>

<?php    

 }
 ?>   
 </tbody>     
</table>            
          </div>  
        </div>
      </div>
    </div>
  </div>
</div>
</div>
<!-- Optional JavaScript -->
<!-- jQuery first, then Popper.js, then Bootstrap JS -->
<!-- Optional JavaScript -->
<!-- jQuery first, then Popper.js, then Bootstrap JS -->

<script src="<?php print Kwed::url_for("/k/assets/js/jquery-3.4.1.min.js") ?>"></script>
<script src="<?php print Kwed::url_for("/k/assets/js/popper.min.js") ?>"></script>
<script src="<?php print Kwed::url_for("/k/assets/js/bootstrap.min.js") ?>"></script>
</body>
</html>
 <script>
    $("#menu-toggle").click(function(e) {
      e.preventDefault();
      if ($(this).hasClass("fa-times")) {
      $(this).removeClass("fa-times")
      $(this).addClass("fa-bars")
      }else if($(this).hasClass("fa-bars")){
      $(this).removeClass("fa-bars")
      $(this).addClass("fa-times")
      }
      $("#wrapper").toggleClass("toggled");
    });


  </script>

<?php  Database::db_disconnect($db); ?>