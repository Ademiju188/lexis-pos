<?php



/*


This Web Application was developed by LexisPOS With KWED ON JUNE 2019.

-----------LEXISPOS CONTATCT----------

FULLNAME:   MICHAEL MUKOLU BANWUZIA (MIKI)
FACEBOOK:   https://web.facebook.com/infolexispos/
TWITTER:    https://twitter.com/miki_20061/
EMAIL:      jomaxcomputers@outlook.com
PHONE:      +2348063908486 / +2348173948669
WEBSITE:    https://www.lexispos.com/

-----------KWED'S CONTATCT----------

FULLNAME:   WILLIAMS KINGSLEY (KWED)
FACEBOOK:   https://web.facebook.com/kwedbh/
TWITTER:    https://twitter.com/Kwedbh/
INSTAGRAM:  https://www.instagram.com/kwedbh1
EMAIL:      kwedng@gmail.com / kingsleywilliamsdaniel@gmail.com / kwedng@outlook.com
PHONE:      +2348106164751 / +2349078728644
WEBSITE:    https://www.kwed.website/


-----------WARNING----------

This Web App should not been used in any form without the prior notice written to the above contacts


*/




if ($_SERVER['REQUEST_METHOD'] == 'POST') {

	$cash = (float)$_POST['cash'];
	$pos = (float)$_POST['pos'];
	$transfer = (float)$_POST['transfer'];
	$total_transaction_amount = (float)$_POST['total_transaction_amount'];

	// FIXED: Always calculate change so user can see if they're overpaying
	// Server-side validation will prevent submission when POS/Transfer exceeds total
	$cash_total = $cash + $pos + $transfer;
	$total = $cash_total - $total_transaction_amount;

	print number_format($total,2);
}
