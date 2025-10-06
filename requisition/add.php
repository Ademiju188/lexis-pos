<?php require_once '../private/initialize.php';

Kwed::require_login();

if (Kwed::is_post_request()) {

    $args = $_POST;

    $id_number = Store::find_by_idnumb($args['val']);

    // die();


    $sql = "INSERT INTO temp_req (product_id, qty_requested,	user_id,	date_only,	time_only,	serial	) ";
    
    $sql .= "VALUES( ";

    $sql .= "'".Kwed::e($id_number->id_number)."', ";

    $sql .= "'1', ";

    $sql .= "'".Kwed::e($logged_user->id)."', ";

    $sql .= "'".Kwed::e($date_only)."', ";

    $sql .= "'".Kwed::e($time_only)."', ";

    $sql .= "'".Kwed::e($_SESSION['serial'])."' ";

    $sql .= ")";

    // print $sql;


    $sql_b = "SELECT * FROM temp_req ";

    $sql_b .= "WHERE product_id =  '".Kwed::e($id_number->id_number)."'";

    $sql_b .= "AND serial = '".$_SESSION['serial']."' ";

    $result_b = $db->query($sql_b);

    if ($result_b->num_rows >= 1): ?>
        <script>alert('Already Added.')</script>
    <?php else:
      $result = $db->query($sql);

    endif;    

    // die();


    // die();

        // $result = $new_product->save();

        //if ($result) {?>

<script type="text/javascript">
var track_no = "<?php print $_SESSION['serial'] ?>";


function sent(track_no) {
  var interval = null;
  $.get({
    url: "sent.php",
    data: {
      track_no: track_no
    },
    success: function(data) {
      $(".sent").html(data)
      clearInterval(interval);
    }
  })
}


sent(track_no);

</script>

<?php 

}