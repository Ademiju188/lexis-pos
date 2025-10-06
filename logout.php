<?php
/*This website was developed by Kwed.
Contact Info are as following.
FacebookK kwedbh
Email: kwedng@gmail.com
Phone 09078728644 (Call and text Only)
Whatsapp 08106164751.
*/
require './private/initialize.php';

$message = " logs out of the application";

Notification::postNotification($logged_user, $message);

$session->logout();

Kwed::redirect_to(Kwed::url_for('/'));
