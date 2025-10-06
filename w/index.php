<?php
require_once '../private/initialize.php';

function time_ago($timestamp)
{
    $time_ago = strtotime($timestamp);
    $current_time = time();
    $time_difference = $current_time - $time_ago;
    $seconds = $time_difference;
    $minutes = round($seconds / 60);  // value 60 is seconds
    $hours = round($seconds / 3600);  // value 3600 is 60 minutes * 60 sec
    $days = round($seconds / 86400);  // 86400 = 24 * 60 * 60;
    $weeks = round($seconds / 604800);  // 7*24*60*60;
    $months = round($seconds / 2629440);  // ((365+365+365+365+366)/5/12)*24*60*60
    $years = round($seconds / 31553280);  // (365+365+365+365+366)/5 * 24 * 60 * 60
    if ($seconds <= 60) {
        return 'Just Now';
    } else if ($minutes <= 60) {
        if ($minutes == 1) {
            return 'one minute ago';
        } else {
            return "$minutes minutes ago";
        }
    } else if ($hours <= 24) {
        if ($hours == 1) {
            return 'an hour ago';
        } else {
            return "$hours hrs ago";
        }
    } else if ($days <= 7) {
        if ($days == 1) {
            return 'yesterday';
        } else {
            return "$days days ago";
        }
    }
}

Mike::require_login();
Mike::is_waiter();
?>

<?php require_once SHARED_PATH . '/waiter_header.php'; ?>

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
            <!--<h5 class="card-title mb-0">Today Sales: <span class="show_today_sales"></span></h5>-->
          </div>
        </div>


<?php
foreach (Broadcast::find_by_receiver($date_only, 'Waiter') as $key):
    $user = Admin::find_by_id($key->user_id);

?>

<div class="alert alert-success" role="alert">
  <h6 class="text-white font-weight-bolder">Sent By: <?php print Mike::h(strtoupper($user->username)) ?></h6>

  <p><?php print nl2br($key->message) ?></p>
</div>  
<?php endforeach; ?>

<div class="">

  <span class=""><i class="fas fa-square text-success"></i> Available</span>

    &nbsp;&nbsp;&nbsp;&nbsp;
  <span class=""><i class="fas fa-square text-danger"></i> Occupied</span>
</div>

<br>

      </div>
    </div>
    
<div class="row">

  <?php foreach (CustTable::find_all(['assigned_to' => $logged_user->username, 'order_by' => 'in_use DESC, id ASC']) as $customer_table): ?>  
  
  <div class="col-md-3 col-sm-6 mb-4">
    
    <div class="card">
  <div class="card-body">
    
    <p class="mb-4">
      
      <span class="float-left"><?php print Mike::h($customer_table->table_no) ?></span>

      <?php if ($customer_table->in_use == '1'): ?>
        <span class="float-right">
          
          <?php

        $sql = "SELECT SUM(total_amount) AS total_amount FROM temp_transactions WHERE tracking_no = '" . Mike::e($customer_table->tracking_no) . "' ";

        $result = $db->query($sql);

        $row = $result->fetch_assoc();

        if ($row['total_amount'] < 1) {
            $sql_update = 'UPDATE customers_table SET in_use = 0 ';

            $sql_update .= "WHERE tracking_no = '" . Mike::e($customer_table->tracking_no) . "'  ";

            // print $sql_update;

            $result_update = $db->query($sql_update);

            if ($result_update) {
                $session->message('Table Updated');
                Mike::redirect_to(Mike::url_for('/'));
            }
        }

        $sql_r = "SELECT remarks FROM remarks WHERE tracking_no = '" . Mike::e($customer_table->tracking_no) . "' ";

        $result_r = $db->query($sql_r);

        $row_r = $result_r->fetch_assoc();

        $discount = Query::discount($customer_table->tracking_no);

        $row_discount = $discount['discount'] ?? 0;

        print '<span>' . Mike::h($row_r['remarks'] ?? ' No Remark ') . ' </span>';

        print NAIRA . Mike::h(number_format($row['total_amount'] - $row_discount, 2));

        ?>


        </span>
      <?php endif ?>

      <?php

    $sql = "SELECT * FROM temp_transactions WHERE tracking_no = '" . Mike::e($customer_table->tracking_no) . "' ";

    $sql .= 'AND sent = 0 ';

    $result = $db->query($sql);

    $count = $result->num_rows;

    if ($customer_table->in_use == '0'):
        if ($count >= 1):
?>
        <span class="float-right btn btn-outline-danger  btn-sm">On Hold</span>

      <?php endif;
    endif; ?>

    </p>

    <div class="mb-3" style="clear: both;"></div>

          <div class="progress progress-sm rounded-0 mb-1">
            <div class="progress-bar 
            bg-<?php
    if ($customer_table->in_use == '0') {
        print 'success';
    } elseif ($customer_table->in_use == '1') {
        print 'danger';
    }
?>" role="progressbar" style="width: 100%" aria-valuenow="100"
              aria-valuemin="0" aria-valuemax="100">
            </div>
          </div>  


<?php

    $sql = 'SELECT date_only,time_only FROM temp_transactions ';
    $sql .= "WHERE tracking_no = '" . mysqli_real_escape_string($db, $customer_table->tracking_no) . "' ";
    $sql .= "AND sent = '1' ";
    $sql .= 'ORDER BY id DESC ';
    // $sql .= "LIMIT 200 ";
    // $sql .="AND served = '1' ";
    // print $sql;
    $seen = mysqli_query($db, $sql);
    $seen_result = $seen->fetch_assoc();
    mysqli_free_result($seen);

    if ($customer_table->in_use == '1'):
        ?>            
          <h6 class="text-center text-info">

<?php
        $seen_result_transaction = $seen_result['date_only'] . ' ' . $seen_result['time_only'];
        print time_ago($seen_result_transaction);
        ?>            

          </h6>  
<?php endif ?>          
  </div>
</div>

<a class="stretched-link" href="<?php print Mike::url_for('/w/menu?t=' . Mike::h($customer_table->tracking_no)) ?>"></a>
  </div>

<?php endforeach; ?>

</div>     

  </div>

</div>
<!-- Footer -->

<?php require_once SHARED_PATH . '/waiter_footer.php'; ?>

<script type="text/javascript">
  
  $(document).ready(function () {
 $.get({
    url: "<?php print Mike::url_for('/w/show_today_sales.php') ?>",   
    success:function(data) {
      $(".show_today_sales").html(data)
      // clearInterval(interval);
    }
  })
});

</script>