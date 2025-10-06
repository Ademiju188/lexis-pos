<?php

require_once __DIR__ . '/helper.php';

/*

-----------KWED'S CONTATCT----------

FULLNAME:   WILLIAMS KINGSLEY (KWED)
FACEBOOK:   https://web.facebook.com/kwedbh/
TWITTER:    https://twitter.com/Kwedbh/
INSTAGRAM:  https://www.instagram.com/kwedbh1
EMAIL:      kwedng@gmail.com / kingsleywilliamsdaniel@gmail.com / kwedng@outlook.com
PHONE:      +2348106164751 / +2349078728644

 */

ob_start(); // output buffering is turned on

error_reporting(1);
ini_set('display_errors', 1);

// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);

// Assign file paths to PHP constants

// __FILE__ returns the current path to this file

// dirname() returns the path to the parent directory

define("PRIVATE_PATH", dirname(__FILE__));

define("PROJECT_PATH", dirname(PRIVATE_PATH));

define("PUBLIC_PATH", PROJECT_PATH . '/public');

define("SHARED_PATH", PRIVATE_PATH . '/shared');

define("API_PATH", PRIVATE_PATH . '/api');

$public_end = strpos($_SERVER['SCRIPT_NAME'], '/') + 0;

$doc_root = substr($_SERVER['SCRIPT_NAME'], 0, $public_end);

define("WWW_ROOT", $doc_root);

define("NAIRA", '₦');

define('SELLER', 'waiter');

// Load class definitions manually

// -> Individually

// require_once('classes/admin.class.php');

// -> All classes in directory

foreach (glob('classes/*.class.php') as $file) {

    require_once $file;

}

// Autoload class definitions

function my_autoload($class)
{

    if (preg_match('/\A\w+\Z/', $class)) {

        include 'classes/' . $class . '.class.php';

    }

}

spl_autoload_register('my_autoload');

date_default_timezone_set("Africa/Lagos");

$db = Database::db_connect();

databaseObject::set_database($db);

ini_set('max_execution_time', 0);

$errors = [];

$session = new Session;

$siteinfo = Site::find_by_id(1);

$company_name = Kwed::h($siteinfo->company_name);

define('COMPANY_NAME', $company_name);

$logged_user = Admin::find_by_username($_SESSION['username'] ?? "");

$username = Kwed::f($logged_user->username ?? '');

$business_day = Query::business_day();

$date_only = Kwed::h($business_day['business_date']);

$time_only = date('h:i:s a');

$complete_date = date("F j, Y, g:i a");

// print_r($session);

// $payment_type = ['Cash', 'POS','Transfer','Cash,POS','Transfer,Cash', 'Transfer,POS','Transfer,Cash,POS',"Credit",'Credit,POS,Transfer',"Credit,POS,Cash","Credit,Transfer","Credit,POS"] ;

$payment_type = ['Cash', 'POS', 'Transfer', 'Cash,POS', 'Transfer,Cash', 'Transfer,POS', 'Transfer,Cash,POS'];

$mins_cur_date = date('Y-m-d', strtotime('-1 day', strtotime($date_only)));

$void_reasons = [
    'System Error',
    'Out Of Stock',
    'Customer Left',
    'Order Changed',
    'Customer Rejected',
    'Late Delivery',
    'Mistakenly Booked',
    'Test running software',
];

//Do Not Delete this line
define("SELLING_POINT", 'store');

// Use this for the waiter selling point

//store or shop

define("SELLING_POINT2", $siteinfo->selling_point);

define("DOMAIN_PATH", "https://lexispos.com/test/data_save/");

define('BAR_MAN_CATEGORY', 'DRINKS');

define('KITCHEN_CATEGORY', 'FOODS');

define('COCKTAIL_CATEGORY', 'COCKTAILS');

define('SENDER_NAME', 'LEXISPOS');

define('VAT', '0');

define('CONSUMPTION_FEE', '5');

define('VAT_CONSUMPTION', VAT + CONSUMPTION_FEE);

// define('MATH_RULE',  (100 + 12.5) / 100 );

define('MATH_RULE', 1);

