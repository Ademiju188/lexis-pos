<?php  require_once '../../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('store');?>

<?php 


$id = $_GET['id'];

$store = Store::find_by_id($id);

if (!$store) {
	
	$sql = "DELETE FROM shop WHERE id_number = '".Kwed::e($store->id_number)."' ";

	$sql .= "LIMIT 1";

	$db->query($sql);

	$session->message("Product Not Found");

	Kwed::redirect_to(Kwed::url_for("/inventory/store/"));
}

$result = $store->delete($id);

if ($result) {

	$sql = "INSERT INTO store_delete(id_number,	product_name,	price,	date_only,	time_only,	user_id) ";

	$sql .= "VALUES( ";

	$sql .= "'".Kwed::e($store->id_number)."', ";

	$sql .= "'".Kwed::e($store->name)."', ";

	$sql .= "'".Kwed::e($store->selling_price)."', ";

	$sql .= "'".Kwed::e($date_only)."', ";

	$sql .= "'".Kwed::e($time_only)."', ";

	$sql .= "'".Kwed::e($logged_user->id)."' ";

	$sql .= ")";

	$result = $db->query($sql);

	if ($result) {

  $session->message('Product was deleted successfully.');
  Kwed::redirect_to(Kwed::url_for("/inventory/store/"));

	}
	
}

