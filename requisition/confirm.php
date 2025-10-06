<?php require_once '../private/initialize.php';

Kwed::require_login();

$db_name = Db_Credentials::set_Dbname();

// die();

$mysqli = new mysqli("localhost","secretlo_lateef","9FS37p5n#YFr@u",STORE_DB);

// Check connection
if ($mysqli -> connect_errno) {
  echo "Failed to connect to MySQL: " . $mysqli -> connect_error;
  exit();
}

$sql = "

INSERT INTO ".STORE_DB.".req(branch_from ,product_id,	qty_requested,	sent,	user_id,	admin_id,	date_only,	time_only,	serial )
 SELECT '".BRANCH_NAME."', product_id,	qty_requested,	'1',	user_id,	admin_id,	date_only,	time_only,	serial  FROM ".$db_name.".temp_req
 WHERE serial = '" . Kwed::e($_SESSION['serial']) . "';

";

// print $sql;

$result = $mysqli->query($sql);

if ($result) {


$sql = "DELETE FROM temp_req WHERE user_id = '".$logged_user->id."' ";

$db->query($sql);

unset($_SESSION['serial']);

$session->message("Requested Successfully");

Kwed::redirect_to(Kwed::url_for("/requisition/"));

}