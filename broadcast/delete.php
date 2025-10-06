<?php

require_once '../private/initialize.php'; 


$id = $_GET['id'];


$broadcast = Broadcast::find_by_id($id);

if (!$broadcast) {
	
	$session->message("Not found");
	Kwed::redirect_to(Kwed::url_for("/broadcast"));
}

$result = $broadcast->delete($id);

if ($result) {
	
	$session->message("Deleted successfully");
	Kwed::redirect_to(Kwed::url_for("/broadcast"));
}