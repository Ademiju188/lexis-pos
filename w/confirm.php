<?php require_once '../private/initialize.php';

Mike::require_login();
Mike::is_waiter();

if (Mike::is_post_request()) {
  $args = $_POST;
  $transaction = TempTransaction::find_by_tracking_no($args['track_no']);

  if ($transaction->sold_by == $logged_user->id) {
    if ($siteinfo->docket == 1 || $siteinfo->docket == 2 || $siteinfo->docket == 3):
      $result_a = TRUE;
    else:
      $sql = "UPDATE  temp_transactions SET sent = '1' ";
      $sql .= " WHERE tracking_no = '" . Mike::e($args['track_no']) . "' ";
      $result_a = $db->query($sql);
    endif;

    if ($result_a) {
      $sql = "UPDATE  customers_table SET in_use = '1' WHERE tracking_no = '" . Mike::e($args['track_no']) . "' ";

      $result_b = $db->query($sql);
      if ($result_b) {
        $message = " placed an order on table " . Mike::h($transaction->table_no);
        Notification::postNotification($logged_user, $message);
        if ($siteinfo->docket == 1): ?>
          <script>
            window.location = "<?php print Mike::url_for("/w/print_docket.php?tracking_no=" . Mike::h($args['track_no'])) ?>";
          </script>


        <?php elseif ($siteinfo->docket == 2): ?>
          <script>
            window.location = "<?php print Mike::url_for("/w/print_docket2.php?tracking_no=" . Mike::h($args['track_no'])) ?>";
          </script>
        <?php elseif ($siteinfo->docket == 3): ?>
          <script>
            window.location = "<?php print Mike::url_for("/w/print_docket3.php?tracking_no=" . Mike::h($args['track_no'])) ?>";
          </script>
        <?php else: ?>
          <script>
            window.location = "<?php print Mike::url_for("/w") ?>"
          </script>
        <?php endif;
      }
    }
  } else {
    print "<script>alert('You cannot confirm someone else's order')</script>";
  }
} ?>
<script type="text/javascript">
  var track_no = $(".get_tracking_no").attr('id');
  function sent(track_no) {
    var interval = null;
    $.get({
      url: "<?php print Mike::url_for("/w/sent.php") ?>",
      data: { track_no: track_no },
      success: function (data) {
        $(".sent").html(data)
        clearInterval(interval);
      }
    })
  }

  sent(track_no);

  function sum(track_no) {
    var interval = null;
    $.get({
      url: "<?php print Mike::url_for("/w/sum.php") ?>",
      data: { track_no: track_no },
      success: function (data) {
        $("#sum").html(data)
        clearInterval(interval);
      }
    })
  }
  sum(track_no);

</script>