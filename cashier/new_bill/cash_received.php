<?php  require_once '../../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('receive_cash');?>

<?php 

$id = $_GET['cash_received'];

$cash_received = ReceiveCash::find_by_id($id);

if (!$cash_received) {
	
	print "<script> alert('The Receipt wasnt found') </script>";

	die();
}

$result = $cash_received->delete($id);


?>

<?php if ($result): ?>

	<script type="text/javascript">
	
      function search_receipt() {
      	
            $.post({
        url: "fetch.php",
        success:function(data) {
          $("tbody").html(data)
        }
      })
    }


search_receipt();


</script>


<?php endif ?>


