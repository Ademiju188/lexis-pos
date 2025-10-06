<?php  require_once '../private/initialize.php';  ?>


<?php $page_title = "Print Receipt"; 


 $tracking_no = $_GET['tracking_no'];

 $transaction = TempTransaction::find_by_track_number($tracking_no);

 if (!$transaction) {
   

  $session->message("There was an error proccessing your request");
  Mike::redirect_to(Mike::url_for("/w/"));

 }


  $seen_served = Query::check_receipt_status($tracking_no);

  if (mysqli_num_rows($seen_served) >= 1) {

  $session->message('Sorry you cannot print a receipt at this moment, please confirm if all items has been attended to, or contact your supervisor.');
   Mike::redirect_to(Mike::url_for("/w/"));
 }

 $sql = "SELECT * FROM bill WHERE tracking_code = '".$db->escape_string($tracking_no)."' ";
 $result = $db->query($sql);

 if ($result->num_rows < 1) {
   $session->message('Please make sure you click on print bill first before printing receipt.');
   Mike::redirect_to(Mike::url_for("/w/"));
 }


 $find_by_track_number =  TempTransaction::find_by_track_number($tracking_no);

 $reciept_row_b = TempTransaction::find_by_track_number($tracking_no);

$sql = "SELECT * FROM receipt WHERE tracking_code = '".mysqli_real_escape_string($db,$tracking_no)."' ";

$reciept = mysqli_query($db,$sql);
// $reciept_row = mysqli_fetch_assoc($reciept);

if (mysqli_num_rows($reciept) >= 1) {
     $session->message("Sorry this reciept has already been printed and does not longer exist for that specific table No");
   Mike::redirect_to(Mike::url_for("/w/"));
}

 if ($find_by_track_number == false) {
  Mike::redirect_to(Mike::url_for("/w/"));
 }
 ?>



<?php

$sql_discount = "SELECT  amount  AS discount_amount FROM discount ";
$sql_discount .= "WHERE tracking_code = '".mysqli_real_escape_string($db,$tracking_no)."' ";
 // print $sql_discount;
$discount_result = mysqli_query($db,$sql_discount);

if ($discount_result->num_rows >= 1) {
  
$discount_row = mysqli_fetch_assoc($discount_result);
$discount_result->free();

}else{

  $discount_row['discount_amount'] = 0;
}
?>

<?php 

$sum_total = TempTransaction::sum_transaction($tracking_no);

$total_transaction_amount =  (float)$sum_total['total_amount'] - (float)$discount_row['discount_amount'] ;

 ?>


  <?php

if (Mike::is_post_request()) {

  $args = $_POST['transaction'];

  $total_amount_paid = array_sum($args);

  if (isset($_POST['all'])) {

    if ($args['pos'] >= 1) {

   $pos_cash = (float)$args['pos'] + (float)$args['cash'];

   }
   if ($args['transfer'] >= 1) {

   $transfer_cash = (float)$args['transfer'] +(float)$args['cash'];

   }

   if ($args['transfer'] >= 1 && $args['pos'] >= 1) {

   $transfer_pos = (float)$args['transfer']+(float)$args['pos'];

   }

  if ($total_transaction_amount > $total_amount_paid) {
    
    $errors[] = "Amount Must be Greater than the inputed value..";

  }elseif ($args['pos'] >  $total_transaction_amount 
              || $args['transfer'] >  $total_transaction_amount 
              || $pos_cash >  $total_transaction_amount
              || $transfer_cash > $total_transaction_amount
              || $transfer_pos > $total_transaction_amount) 
  {
     $errors[] = "".Mike::f(Admin::find_by_id($logged_user->id)->full_name)." , This system doesnt give change on POS and Transfer so please input the exact amount of the transaction.";
  }
  }
   if ((isset($_POST['debt_btn'])) && ($total_amount_paid > $total_transaction_amount)) {

    // PRINT $total_amount_paid;

    // print "<br>";


    // print $total_transaction_amount;

    $errors[] = "Amount Must be Greater than the inputed value..";
  }else{

    
    $sql = "INSERT INTO temp_cash (amount,   tracking_no,   date_only ,  time_only,   user_id   ) ";

    $sql .= "VALUES( ";

    $sql .= "'".Mike::e($args['cash'])."', ";

    $sql .= "'".Mike::e($find_by_track_number->tracking_no)."', ";

    $sql .= "'".Mike::e($date_only)."', ";

    $sql .= "'".Mike::e($time_only)."', ";

    $sql .= "'".Mike::e($logged_user->id)."' ";

    $sql .= ") ";

    // $a = $db->query($sql);


    $sql = "INSERT INTO temp_pos (amount,   tracking_no,   date_only ,  time_only,   user_id   ) ";

    $sql .= "VALUES( ";

    $sql .= "'".Mike::e($args['pos'])."', ";

    $sql .= "'".Mike::e($find_by_track_number->tracking_no)."', ";

    $sql .= "'".Mike::e($date_only)."', ";

    $sql .= "'".Mike::e($time_only)."', ";

    $sql .= "'".Mike::e($logged_user->id)."' ";

    $sql .= ") ";

    // $b = $db->query($sql);

    
    $sql = "INSERT INTO temp_transfer (amount,   tracking_no,   date_only ,  time_only,   user_id   ) ";

    $sql .= "VALUES( ";

    $sql .= "'".Mike::e($args['transfer'])."', ";

    $sql .= "'".Mike::e($find_by_track_number->tracking_no)."', ";

    $sql .= "'".Mike::e($date_only)."', ";

    $sql .= "'".Mike::e($time_only)."', ";

    $sql .= "'".Mike::e($logged_user->id)."' ";

    $sql .= ") ";

    // $c = $db->query($sql);


if (isset($_POST['debt_btn'])) {
    
    $sql = "INSERT INTO debt (amount,   tracking_no,   date_only ,  time_only,   user_id ,given_to , given_phone, amount_paid ) ";

    $sql .= "VALUES( ";

    $sql .= "'".Mike::e($total_transaction_amount)."', ";

    $sql .= "'".Mike::e($find_by_track_number->tracking_no)."', ";

    $sql .= "'".Mike::e($date_only)."', ";

    $sql .= "'".Mike::e($time_only)."', ";

    $sql .= "'".Mike::e($logged_user->id)."', ";

    $sql .= "'".Mike::e($_POST['debt'])."', ";

    $sql .= "'".Mike::e($_POST['debt_phone'])."', ";

    $sql .= "'".Mike::e($total_amount_paid)."' ";
   

    $sql .= ") ";

    // print $sql;

    $d = $db->query($sql);

}    


  if ($a && $b && $c) {

Mike::redirect_to(Mike::url_for("/w/receipt?tracking_no=".Mike::h($transaction->tracking_no)));


  }else{ $errors['There was an error']; }

}
}else{
  $cash = "";
  $pos = "";
  $transfer = "";
  $full_name = "";
  $phone_no = "";
  $amount_paying = "";
  $hidden_total = "";
 }

 ?>


<?php require_once SHARED_PATH.'/waiter_header.php'; ?>

<!-- ==================================== CONTENT WRAPPER ===================================== -->

<div class="content-wrapper" id="" v-cloak>
  <div class="content">
    <!-- For Components documentaion -->
    <div class="row">
      <!-- first container -->
      <!--second container-->
      <div class="col-12 mb-4">
        <div class="card card-default">
          <div class="card-body" style="padding-bottom: 1rem;">
            <h5 class="card-title mb-0">Today Amount: <?php print NAIRA. number_format($sum_total['total_amount'],2) ?></h5>
          </div>
        </div>

        <div class="container">
          
<h1  class="text-danger h4"><?php print implode( " ", $errors) ?></h1>  <br>

 <form action="<?php print Mike::h(get_current_path()."?tracking_no=".Mike::h($tracking_no)) ?>" method='POST'>
  
    <div class="row">
    <div class=" col-md-6">
      <label for="inputState">Payment Type</label>
      <select id="payment_type" class="form-control">
        <option selected disabled="">Choose...</option>
        <?php
        foreach ($payment_type as $key):
        ?>
        <option value="<?php print $key; ?>"><?php print $key; ?></option>
      <?php endforeach; ?>
      </select>
    </div>
  </div> 
  <br>

<div class="row">

                      <div class="col-md-2" id="transfer_inp">
      <label class="" for="transfer">Transfer</label>
        <input name="transaction[transfer]" type="number" class="form-control" id="transfer" placeholder="Transfer" value="">
    </div>

    <div class="col-md-2" id="cash_inp">
      <label class="" for="cash_r">Cash</label>
        <input name="transaction[cash]" type="number" class="form-control" id="cash" placeholder="Cash" value="">
    </div> 

        <div class="col-md-2" id="pos_inp">
      <label class="" for="pos">POS</label>
        <input name="transaction[pos]" type="number" class="form-control" id="pos" placeholder="POS" value="">
    </div> 

      
  <div class="col-md-2 comp_inp" >
      <label class="" for="comp_to">Given To</label>
        <input name="comp_to" type="text" class="form-control" id="comp_to" placeholder="Complementary" value="">
    </div>


  <div class="col-md-2 comp_inp" id="">
      <label class="" for="">Phone NO</label>
        <input name="comp_phone" type="number" class="form-control" id="complementary_phone" placeholder="Phone" value="">
    </div>


      
    <div class="col-md-2 debtor_inp">
      <label class="" for="">Debtor Name</label>
        <input name="debt" type="text" class="form-control" id="" placeholder="Debtor's Name" value="">
    </div> 

        <div class="col-md-2 debtor_inp">
      <label class="" for="">Debtor Phone</label>
        <input name="debt_phone" type="number" class="form-control" id="" placeholder="Debtor's Phone" value="">
    </div>

          


    <div class="col-md-2" id="tip_inp">
      <label class="" for="tip">TIP</label>
        <input name="transaction[tip]" type="text" class="form-control" id="tip" placeholder="TIP" value="0">
    </div>  
  </div>
  <br>

<div id="change_receipt">
  <span class="h3">Change:&nbsp;&nbsp;&nbsp;&nbsp;<?php print Mike::h(NAIRA) ?><span id="cal_amout" class="text-success"></span></span>
   <br><br>
  <button name="all" id="print" class="btn-success btn" type="submit">Print 
  Reciept</button>

  <button name="debt_btn" id="debt_btn" class="btn-success btn" type="submit">Print Debt</button>
</div>

    </form>  


        </div>

<br>

      </div>
    </div>
    
<div class="row">

<div class="container">
  


</div>

</div>     

  </div>

</div>
<!-- Footer -->

<?php require_once SHARED_PATH.'/waiter_footer.php'; ?>



  <script type="text/javascript">
   $(function() {

$("#cash_inp").hide();
$("#pos_inp").hide();
$("#transfer_inp").hide();
$("#tip_inp").hide();
$(".comp_inp").hide();
$(".debtor_inp").hide();
$("#change_receipt").hide();
$("#debt_btn").hide();

$( "#payment_type" ).on('change', function() {

    $("input").val('');
    $("#tip").val('0')


    var val = $.trim($(this).val())
  
  if (val == "Cash") {

    $("#cash_inp").show();
    $("#pos_inp").hide(); 
    $("#transfer_inp").hide();
    $(".debtor_inp").hide();
 
  }else if (val == "POS") {
        $("#cash_inp").hide();
 
    $("#pos_inp").show(); 
    $("#transfer_inp").hide();
    $(".debtor_inp").hide();

  }else if (val == "Transfer,POS") {
    $("#cash_inp").hide();
    $("#pos_inp").show(); 
    $("#transfer_inp").show();
    $(".debtor_inp").hide();


  }else if (val == "Cash,POS") {
    $("#cash_inp").show();
    $("#pos_inp").show(); 
    $("#transfer_inp").hide();
    $(".debtor_inp").hide();


  }else if (val == "Transfer,Cash") {
        $("#cash_inp").show();
    $("#pos_inp").hide(); 
    $("#transfer_inp").show();
    $(".debtor_inp").hide();


  }else if (val == "Transfer") {
        $("#cash_inp").hide();
    $("#pos_inp").hide(); 
    $("#transfer_inp").show();
    $(".debtor_inp").hide();


  }else if (val == "Credit") {
    $(".debtor_inp").show();
    $("#cash_inp").show();
    $("#pos_inp").show(); 
    $("#transfer_inp").show();
    $("#print").hide();
    $("#debt_btn").show();

  }
  // else if (val == "Credit,POS,Transfer") {
  //   $(".debtor_inp").show();
  //   $("#pos_inp").show(); 
  //   $("#transfer_inp").show();
  //   $("#cash_inp").hide();


  // }else if (val == "Credit,POS,Cash") {
  //   $(".debtor_inp").show();
  //   $("#pos_inp").show(); 
  //   $("#cash_inp").show();
  //   $("#transfer_inp").hide();


  // }else if (val == "Credit,Transfer") {
  //   $(".debtor_inp").show();
  //   $("#pos_inp").hide(); 
  //   $("#cash_inp").hide();
  //   $("#transfer_inp").show();


  // }else if (val == "Credit,POS") {
  //   $(".debtor_inp").show();
  //   $("#pos_inp").show(); 
  //   $("#cash_inp").hide();
  //   $("#transfer_inp").hide();


  // }
  else if (val == "Transfer,Cash,POS") {
    $(".debtor_inp").hide();
    $("#pos_inp").show(); 
    $("#cash_inp").show();
    $("#transfer_inp").show();


  }

  $("#change_receipt").show();
  $("#tip_inp").show();

});
     
   })

   $("#cash, #pos , #transfer,#de").on('keyup keypress blur change', function() {

      // $("#print").removeAttr("disabled", '');

var cash = $("#cash").val();
var pos = $("#pos").val();
var transfer = $("#transfer").val();
var total_amount_ajax = $(".total_amount_ajax").attr('id');
$("#t_amount").text(total_amount_ajax);


  $.post({
    url: "cal_amount.php",
    data:{cash:cash,pos:pos,transfer:transfer,total_amount_ajax:total_amount_ajax},
    success:function(data) {
      $("#cal_amout").text(data + "")
    }
  })

  });
  </script>