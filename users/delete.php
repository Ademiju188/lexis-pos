<?php  require_once '../private/initialize.php';  ?>

<?php 

Kwed::require_login();

Role::allow('create_user');

Role::allow('create_user');

$id = $_GET['id'];

$user = Admin::find_by_id($id);

if (!$user) {
	
	$session->message("User Not Found");

	Kwed::redirect_to(Kwed::url_for("/users/"));
}

$result = $user->delete($id);

if ($result) {
	
  $session->message('User was deleted successfully.');
  Kwed::redirect_to(Kwed::url_for("/users/"));
}

