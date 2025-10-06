<?php  require_once '../../private/initialize.php';


Kwed::require_login();?>

<?php Role::allow('debtors');?>


<?php $page_title = "Print Receipt";


 $tracking_no = $_GET['tracking_no'];

 $transaction = Transaction::find_by_track_number($tracking_no);

 if (!$transaction) {


  // $session->message("There was an error proccessing your request");
  Kwed::redirect_to(Kwed::url_for("/"));

 }


  $seen_served = Query::check_receipt_status($tracking_no);

  if (mysqli_num_rows($seen_served) >= 1) {

  $session->message('Sorry you cannot print a receipt at this moment, please confirm if all items has been attended to, or contact your supervisor.');
   Kwed::redirect_to(Kwed::url_for("/"));
 }



 $find_by_track_number =  Transaction::find_by_track_number($tracking_no);

 $reciept_row_b = Transaction::find_by_track_number($tracking_no);

  $sql = "SELECT * FROM debt WHERE tracking_no = '".Kwed::e($transaction->tracking_no)."' ";

  $sql .= "AND cleared = '1' ";

 $result = $db->query($sql);

 if ($result->num_rows >= 1) {

    $session->message("Sorry debt cleared");
    Kwed::redirect_to(Kwed::url_for("/"));

 }


$sql = "SELECT * FROM receipt WHERE tracking_code = '".mysqli_real_escape_string($db,$tracking_no)."' ";

// print $sql;
// die();

$reciept = mysqli_query($db,$sql);
// $reciept_row = mysqli_fetch_assoc($reciept);

if (mysqli_num_rows($reciept) < 1) {
     $session->message("Sorry debt receipt not found");
   Kwed::redirect_to(Kwed::url_for("/"));
}

 if ($find_by_track_number == false) {
  Kwed::redirect_to(Kwed::url_for("/"));
 }
 ?>



<?php

// $sql_discount = "SELECT  amount  AS discount_amount FROM discount ";
// $sql_discount .= "WHERE tracking_code = '".mysqli_real_escape_string($db,$tracking_no)."' ";
//  // print $sql_discount;
// $discount_result = mysqli_query($db,$sql_discount);

// if ($discount_result->num_rows >= 1) {

// $discount_row = mysqli_fetch_assoc($discount_result);
// $discount_result->free();

// }else{

//   $discount_row['discount_amount'] = 0;
// }

  $discount = Query::discount($transaction->tracking_no);

  $discount_row = $discount['discount'] ?? 0;
?>

<?php

$sum_total = Transaction::sum_transaction($tracking_no);

$sql = "SELECT amount_paid,amount FROM debt WHERE tracking_no = '".Kwed::e($transaction->tracking_no)."' ";

$sql .= "AND cleared = '0' ";

$result = $db->query($sql);

$row_debt = $result->fetch_assoc();

$result->free();

$total_transaction_amount =  (float)$row_debt['amount'] - (float)$row_debt['amount_paid'] ;

 ?>


  <?php

if (Kwed::is_post_request()) {

$args = $_POST['transaction'];
$pos_transfer = floatval($args['transfer']) + floatval($args['pos']);
$pos_cash = floatval($args['cash']) + floatval($args['pos']);
$transfer_cash = floatval($args['cash']) + floatval($args['transfer']);
$pos_cash_transfer = floatval($args['cash']) + floatval($args['transfer']) + floatval($args['pos']);


// print_r($args);

// die();

$total_amount_paid = array_sum($args);

// FIXED: Enhanced validation for POS and Transfer payments in cashier debtor
// POS and Transfer cannot exceed total amount when used alone
if (floatval($args['pos']) > $total_transaction_amount && $args['cash'] == 0 && $args['transfer'] == 0) {
    $session->message("POS payment cannot exceed the total amount. No change will be given.");
    Kwed::redirect_to(Kwed::url_for("/cashier/debtor/check?tracking_no=".Kwed::h($transaction->tracking_no)));
}

if (floatval($args['transfer']) > $total_transaction_amount && $args['cash'] == 0 && $args['pos'] == 0) {
    $session->message("Transfer payment cannot exceed the total amount. No change will be given.");
    Kwed::redirect_to(Kwed::url_for("/cashier/debtor/check?tracking_no=".Kwed::h($transaction->tracking_no)));
}

// Combined POS and Transfer cannot exceed total amount
if ((floatval($args['pos']) + floatval($args['transfer'])) > $total_transaction_amount && $args['cash'] == 0) {
    $session->message("Combined POS and Transfer payments cannot exceed the total amount. No change will be given.");
    Kwed::redirect_to(Kwed::url_for("/cashier/debtor/check?tracking_no=".Kwed::h($transaction->tracking_no)));
}

if ($total_amount_paid < $total_transaction_amount) {

  $session->message("Please enter a valid amount");
  Kwed::redirect_to(Kwed::url_for("/w/check?tracking_no=".Kwed::h($transaction->tracking_no)));
}

if ($pos_transfer > $total_transaction_amount) {

  $session->message("The system doesn't issue change on pos and transfer");
  Kwed::redirect_to(Kwed::url_for("/w/check?tracking_no=".Kwed::h($transaction->tracking_no)));
}

if ($pos_cash > $total_transaction_amount) {

  // $session->message("The system doesn't issue change on pos and transfer");
  Kwed::redirect_to(Kwed::url_for("/w/check?tracking_no=".Kwed::h($transaction->tracking_no)));
}

if ($transfer_cash > $total_transaction_amount) {

  // $session->message("The system doesn't issue change on pos and transfer");
  Kwed::redirect_to(Kwed::url_for("/w/check?tracking_no=".Kwed::h($transaction->tracking_no)));
}

if ($pos_cash_transfer > $total_transaction_amount) {

  // $session->message("The system doesn't issue change on pos and transfer");
  Kwed::redirect_to(Kwed::url_for("/w/check?tracking_no=".Kwed::h($transaction->tracking_no)));
}



if (($args['transfer'] > $total_transaction_amount) || ($args['pos'] > $total_transaction_amount) ) {

  $session->message("The system doesn't issue change on pos and transfer");
  Kwed::redirect_to(Kwed::url_for("/w/check?tracking_no=".Kwed::h($transaction->tracking_no)));
}

if (($args['transfer'] > $total_transaction_amount) || ($args['pos'] >= $total_transaction_amount)  && ($args['cash']) > 0 ) {

  $session->message("The system doesn't issue change on pos and transfer");
  Kwed::redirect_to(Kwed::url_for("/w/check?tracking_no=".Kwed::h($transaction->tracking_no)));
}


if ($args['cash'] >= 1) {

      $sql = "INSERT INTO temp_cash (amount,   tracking_no,   date_only ,  time_only,   user_id   ) ";

    $sql .= "VALUES( ";

    $sql .= "'".Kwed::e($args['cash'])."', ";

    $sql .= "'".Kwed::e($find_by_track_number->tracking_no)."', ";

    $sql .= "'".Kwed::e($date_only)."', ";

    $sql .= "'".Kwed::e($time_only)."', ";

    $sql .= "'".Kwed::e($logged_user->id)."' ";

    $sql .= ") ";

    $a = $db->query($sql);

}

if ($args['transfer'] >= 1) {

      $sql = "INSERT INTO temp_transfer (amount,   tracking_no,   date_only ,  time_only,   user_id   ) ";

    $sql .= "VALUES( ";

    $sql .= "'".Kwed::e($args['transfer'])."', ";

    $sql .= "'".Kwed::e($find_by_track_number->tracking_no)."', ";

    $sql .= "'".Kwed::e($date_only)."', ";

    $sql .= "'".Kwed::e($time_only)."', ";

    $sql .= "'".Kwed::e($logged_user->id)."' ";

    $sql .= ") ";

    $c = $db->query($sql);
}


if ($args['pos'] >= 1) {

    $sql = "INSERT INTO temp_pos (amount,   tracking_no,   date_only ,  time_only,   user_id   ) ";

    $sql .= "VALUES( ";

    $sql .= "'".Kwed::e($args['pos'])."', ";

    $sql .= "'".Kwed::e($find_by_track_number->tracking_no)."', ";

    $sql .= "'".Kwed::e($date_only)."', ";

    $sql .= "'".Kwed::e($time_only)."', ";

    $sql .= "'".Kwed::e($logged_user->id)."' ";

    $sql .= ") ";

    $b = $db->query($sql);


}

if ($a || $b || $c) {


Kwed::redirect_to(Kwed::url_for("/cashier/debtor/receipt?tracking_no=".Kwed::h($transaction->tracking_no)));

}

}

 ?>


<?php require_once SHARED_PATH.'/waiter_header.php'; ?>

<!-- ==================================== CONTENT WRAPPER ===================================== -->


<?php

$sql = "SELECT amount_paid FROM debt WHERE tracking_no = '".Kwed::e($transaction->tracking_no)."' ";

$sql .= "AND cleared = '0' ";

$result = $db->query($sql);

$row_debt = $result->fetch_assoc();

$result->free();


?>
<div class="container">
  <span class="total_transaction_amount" id="<?php print Kwed::h($total_transaction_amount); ?>"></span>
<div class="content-wrapper" id="" v-cloak>
  <div class="content">
    <!-- For Components documentaion -->
    <div class="row">
      <!-- first container -->
      <!--second container-->
      <div class="col-12 mb-4">
        <div class="card card-default">
          <div class="card-body" style="padding-bottom: 1rem;">
            <h5 class="card-title mb-0">Total Amount for debt: <?php

             print NAIRA. number_format($total_transaction_amount,2) ?></h5>
          </div>
        </div>


 <form action="<?php print Kwed::h(get_current_path()."?tracking_no=".Kwed::h($tracking_no)) ?>" method='POST'>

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


  </div>
  <br>

<div id="change_receipt">
  <span class="h3">Change:&nbsp;&nbsp;&nbsp;&nbsp;<?php print Kwed::h(NAIRA) ?><span id="cal_amout" class="text-success"></span></span>
   <br><br>
  <button  id="print" class="btn-success btn" type="submit">Clear
  Debt</button>
</div>

    </form>



<br>

      </div>
    </div>

<div class="row">

<div class="container">



</div>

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


  }else if (val == "Transfer,Cash,POS") {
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
var total_transaction_amount = $(".total_transaction_amount").attr('id');
// $("#t_amount").text(total_amount_ajax);

// FIXED: Always show change calculation so user can see if they're overpaying
// Server-side validation will prevent submission when POS/Transfer exceeds total
$.post({
    url: "cal_amount.php",
    data:{cash:cash,pos:pos,transfer:transfer,total_transaction_amount:total_transaction_amount},
    success:function(data) {
        $("#cal_amout").text(data + "")
    }
});

  });
  </script>
