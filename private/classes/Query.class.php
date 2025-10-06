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




class Query extends DatabaseObject {


static public   function db_disconnect($db_connection)
  {
    $disconnect = mysqli_close($db_connection);
    return $disconnect;
  }
	

  function find_by_catNames($category_name,$sub_category_name) {

    global $db;



    $sql = "SELECT * FROM menu ";

	$sql .="WHERE category_name = '".self::$db->escape_string($category_name)."' ";
  $sql .="AND sub_category_name = '".self::$db->escape_string($sub_category_name)."' ";

    // $sql .= "ORDER BY position ASC";

    //echo $sql;

    $result = mysqli_query($db, $sql);

    // confirm_result_set($result);

    return $result;

  }


  public static function discount($tracking_no)
  {
    global $db;
      $sql ="SELECT SUM(amount) AS discount FROM discount ";
      $sql .="WHERE tracking_no = '".Kwed::e($tracking_no)."' ";
     $result = mysqli_query($db,$sql); 
     $row = mysqli_fetch_assoc($result);
     // print $sql;
     mysqli_free_result($result);
     return $row;
  }

  public static function sum_debtor()
  {
    global $db;
    global $g_date;
      $sql ="SELECT SUM(credit) AS credit FROM reciept ";
      $sql .="WHERE printed = '1' ";
      $sql .="AND date_printed = '".mysqli_real_escape_string($db,$g_date)."' ";
      // $sql_b .= "ORDER BY id DESC ";
     // print $sql;
     $result = mysqli_query($db,$sql); 
     return $result;   

  }  

  public static function find_single_debtors($tracking_no)
  {
    global $db;
    $sql = "SELECT * FROM   debtors WHERE tracking_no = '".mysqli_real_escape_string($db,$tracking_no)."' ";
    $sql_result = mysqli_query($db,$sql);
    return $sql_result_row = mysqli_fetch_assoc($sql_result);
  }


          static public function search_product($product)

  {

    global $db;

    $sql ="SELECT * FROM  product ";

    $sql .="WHERE approved = '1' ";

    $sql .= "AND product_name LIKE '".self::$db->escape_string($product)."%'  ";

    // $sql .="OR category_name LIKE '%".self::$db->escape_string($product)."%' ";

    // $sql .="OR TAG_NO LIKE '%".self::$db->escape_string($product)."%' ";

    // $sql .="OR DATE LIKE '%".self::$db->escape_string($product)."%' ";

    // $sql .="OR id LIKE '%".self::$db->escape_string($product)."%' ";


    $result = mysqli_query($db,$sql);



  if (mysqli_num_rows($result) < 1 ) {

      print "<h4 class=''>" ."No result found" . "</h4>";

  }

  return $result;

  }


            static public function search_menu($product)

  {

    global $db;

    $sql ="SELECT * FROM  menu ";

    $sql .="WHERE product_name LIKE '%".self::$db->escape_string($product)."%' ";

    $sql .="OR category_name LIKE '%".self::$db->escape_string($product)."%' ";

    $sql .="OR TAG_NO LIKE '%".self::$db->escape_string($product)."%' ";

    $sql .="OR DATE LIKE '%".self::$db->escape_string($product)."%' ";

    $sql .="OR id LIKE '%".self::$db->escape_string($product)."%' ";

    $result = mysqli_query($db,$sql);



  if (mysqli_num_rows($result) < 1 ) {

      print "<h4 class=''>" ."No result found" . "</h4>";

  }

  return $result;

  }

              static public function search_store($product)

  {

    global $db;

    $sql ="SELECT * FROM  product ";

    $sql .="WHERE product_name LIKE '%".self::$db->escape_string($product)."%' ";

    $sql .="OR category_name LIKE '%".self::$db->escape_string($product)."%' ";

    $sql .="OR TAG_NO LIKE '%".self::$db->escape_string($product)."%' ";

    $sql .="OR DATE LIKE '%".self::$db->escape_string($product)."%' ";

    $sql .="OR id LIKE '%".self::$db->escape_string($product)."%' ";

    // print($sql);

    $result = mysqli_query($db,$sql);



  if (mysqli_num_rows($result) < 1 ) {

      print "<h4 class=''>" ."No result found" . "</h4>";

  }

  return $result;

  }


  static public function join_cat_and_sub()
  {
    global $db;
      $sql ="SELECT sub_category.name AS sub_category, sub_category.id, category.name AS name, sub_category.name AS cat_name, category.id AS cat_id, sub_category.id AS sub_cat_id
     FROM sub_category
     INNER JOIN category ON sub_category.cat_id  = category.id";
   // print $sql;
   $result = mysqli_query($db,$sql);
   return $result;
  }

  static public function insert_stock_report($category,  $sub_category,  $item , $quantity,  $cost_price,  $selling_price, $re_order_level)
  {
      global $db;
      global $logged_user;

      $uploaded_by = $logged_user->username;
      // $date = date("d F Y H:i");

  $sql = "INSERT INTO stock_report ";
  $sql .="(category,  sub_category,  item , quantity,  cost_price,  selling_price, re_order_level,uploaded_by) ";
  $sql .="VALUES(";
  $sql .="'".mysqli_real_escape_string($db,$category)."', ";
  $sql .="'".mysqli_real_escape_string($db,$sub_category)."', ";
  $sql .="'".mysqli_real_escape_string($db,$item)."', ";
  $sql .="'".mysqli_real_escape_string($db,$quantity)."', ";
  $sql .="'".mysqli_real_escape_string($db,$cost_price)."', ";
  $sql .="'".mysqli_real_escape_string($db,$selling_price)."', ";
  $sql .="'".mysqli_real_escape_string($db,$re_order_level)."', ";
  // $sql .="'".mysqli_real_escape_string($db,$date)."', ";
  $sql .="'".mysqli_real_escape_string($db,$uploaded_by)."' ";
  $sql .=")";
  $result = mysqli_query($db,$sql);
  // print $sql;
  // confirm_query($result);
  if ($result) {
    return true;
  }else {
    print mysqli_error($db);
    self::db_disconnect($db);
    exit();
  }
  }

     public static function sum_transaction($table_no,$username,$tracking_code,$business_day_token)
    {
      global $db;
    $sql ="SELECT SUM(total)  AS total, discount FROM transaction ";
    $sql .="WHERE table_no = '".mysqli_real_escape_string($db,$table_no)."' ";
    $sql .="AND sold_by = '".mysqli_real_escape_string($db,$username)."' ";    
    $sql .= "AND tracking_code = '".mysqli_escape_string($db,$tracking_code)."' ";
    // $sql .= "AND business_day_token = '".mysqli_escape_string($db,$business_day_token)."' ";
    $sql .= "AND order_sent  = '1' ";    
    // print $sql;
    $result = mysqli_query($db,$sql);
    return $result;
    }

    public  static function business_day()
    {
      global $db;

      $sql = "SELECT * FROM business_day ";
      $sql .= "WHERE id =  '1' ";
      $result = mysqli_query($db,$sql);
      $row = mysqli_fetch_assoc($result);
      mysqli_free_result($result);
      return $row;
    }

    public static function get_all_transaction_name($username){
    
          global $db;

      $sql = "SELECT * FROM users ";
      $sql .= "WHERE username =  '".mysqli_real_escape_string($db,$username)."' ";
      // print $sql;
      $result = mysqli_query($db,$sql);
      $row = mysqli_fetch_assoc($result);
      mysqli_free_result($result);
      return $row;
}

public static function check_receipt_status($tracking_no)
{
  global $db;

    $sql = "SELECT * FROM temp_transactions ";
    
    $sql .= "WHERE tracking_no = '".mysqli_real_escape_string($db,$tracking_no)."' ";

     $sql .= "AND served = '0' ";
  // print $sql;
 $result = mysqli_query($db,$sql);
 return $result;
}

public static function new_received_mail()
{
  global $db;
  global $logged_user;

  $sql ="SELECT * FROM message WHERE receiver = '".$logged_user->username."' AND message_read = '0' ";
  $sql_row = mysqli_query($db,$sql);
  return $sql_row;
}

static public function send_new_mail($subject, $message, $username)
{
  global $db;
  global $logged_user;
  global $date;
  
  $sql = "INSERT INTO message (subject, message, sender, receiver,date) ";
  $sql .="VALUES( ";
  $sql .= "'".mysqli_real_escape_string($db,$subject)."', ";
  $sql .= "'".mysqli_real_escape_string($db,$message)."', ";
  $sql .= "'".mysqli_real_escape_string($db,$logged_user->username)."', ";
  $sql .= "'".mysqli_real_escape_string($db,$username)."', ";
  $sql .= "'".$date."' ";

  $sql .=") ";
   // print $sql;

  $result = mysqli_query($db,$sql);

  return $result;
}


public static function update_view($id)
{
  global $db;
  
    $sql ="UPDATE message SET message_read = '1' WHERE id = '".mysqli_real_escape_string($db,$id)."' ";
  $sql_update_message = mysqli_query($db,$sql);
  return $sql_update_message;;
}

public static function role_priv($option = [])
{
  global $db;
  global $logged_user;
  $dashboard = $option['dashboard'] ?? FALSE;
$stock_update_report = $option['stock_update_report'] ?? FALSE;
$voided_item_report = $option['voided_item_report'] ?? FALSE;
$served_item_report = $option['served_item_report'] ?? FALSE;
$auth_item_report = $option['auth_item_report'] ?? FALSE;
$sales_by_item_report = $option['sales_by_item_report'] ?? FALSE;
$sales_analysis_report = $option['sales_analysis_report'] ?? FALSE;
$stock_movement_report = $option['stock_movement_report'] ?? FALSE;
$business_expenses_report = $option['business_expenses_report'] ?? FALSE;
$discount_report = $option['discount_report'] ?? FALSE;
$price_plan_report = $option['price_plan_report'] ?? FALSE;
$waiter_sales_board = $option['waiter_sales_board'] ?? FALSE;
$table_tracking_activity = $option['table_tracking_activity'] ?? FALSE;
$table_tracking_history = $option['table_tracking_history'] ?? FALSE;
$staff = $option['staff'] ?? FALSE;
$roles_priv = $option['roles_priv'] ?? FALSE;
$printed_reciept = $option['printed_reciept'] ?? FALSE;
$print_bill = $option['print_bill'] ?? FALSE;
$menu = $option['menu'] ?? FALSE;
$categories = $option['categories'] ?? FALSE;
$cashier = $option['cashier'] ?? FALSE;
$price_plan = $option['price_plan'] ?? FALSE;
$loyalty = $option['loyalty'] ?? FALSE;
$audit = $option['audit'] ?? FALSE;
$business_expenses = $option['business_expenses'] ?? FALSE;
$store = $option['store'] ?? FALSE;
$company_settings = $option['company_settings'] ?? FALSE;
$end_business_day = $option['end_business_day'] ?? FALSE;
$adjust_stock = $option['adjust_stock'] ?? FALSE;
$approve_stock = $option['approve_stock'] ?? FALSE;
$delete_stock = $option['delete_stock'] ?? FALSE;
$discount = $option['discount'] ?? FALSE;
$void = $option['void'] ?? FALSE;
$menu_update_report = $option['menu_update_report'] ?? FALSE;
$store_update_report = $option['store_update_report'] ?? FALSE;
$bad_item_report = $option['bad_item_report'] ?? FALSE;
$send_message = $option['send_message'] ?? FALSE;

$sql = "SELECT * FROM admin ";
  if ($dashboard) {
    $sql .="WHERE dashboard = '".$dashboard."' ";
    $sql .="AND rank = '".$logged_user->rank."' ";
  }
  if ($stock_update_report) {
    $sql .="WHERE stock_update_report = '".$stock_update_report."' ";
    $sql .="AND rank = '".$logged_user->rank."' ";
  }
  if ($voided_item_report) {
    $sql .="WHERE voided_item_report = '".$voided_item_report."' ";
    $sql .="AND rank = '".$logged_user->rank."' ";
  }
  if ($served_item_report) {
    $sql .="WHERE served_item_report = '".$served_item_report."' ";
    $sql .="AND rank = '".$logged_user->rank."' ";
  }
  if ($auth_item_report) {
    $sql .="WHERE auth_item_report = '".$auth_item_report."' ";
    $sql .="AND rank = '".$logged_user->rank."' ";
  }
    if ($sales_by_item_report) {
    $sql .="WHERE sales_by_item_report = '".$sales_by_item_report."' ";
    $sql .="AND rank = '".$logged_user->rank."' ";
  }
  if ($sales_analysis_report) {
    $sql .="WHERE sales_analysis_report = '".$sales_analysis_report."' ";
    $sql .="AND rank = '".$logged_user->rank."' ";
  }
    if ($business_expenses_report) {
    $sql .="WHERE business_expenses_report = '".$business_expenses_report."' ";
    $sql .="AND rank = '".$logged_user->rank."' ";
  }
  if ($discount_report) {
    $sql .="WHERE discount_report = '".$discount_report."' ";
    $sql .="AND rank = '".$logged_user->rank."' ";
  }
  if ($price_plan_report) {
    $sql .="WHERE price_plan_report = '".$price_plan_report."' ";
    $sql .="AND rank = '".$logged_user->rank."' ";
  }
  
   if ($waiter_sales_board) {
    $sql .="WHERE waiter_sales_board = '".$waiter_sales_board."' ";
    $sql .="AND rank = '".$logged_user->rank."' ";
  }
   if ($table_tracking_activity) {
    $sql .="WHERE table_tracking_activity = '".$table_tracking_activity."' ";
    $sql .="AND rank = '".$logged_user->rank."' ";
  }
  if ($table_tracking_history) {
    $sql .="WHERE table_tracking_history = '".$table_tracking_history."' ";
    $sql .="AND rank = '".$logged_user->rank."' ";
  }
  if ($staff) {
    $sql .="WHERE staff = '".$staff."' ";
    $sql .="AND rank = '".$logged_user->rank."' ";
  }
  if ($roles_priv) {
    $sql .="WHERE roles_priv = '".$roles_priv."' ";
    $sql .="AND rank = '".$logged_user->rank."' ";
  }
  if ($printed_reciept) {
    $sql .="WHERE printed_reciept = '".$printed_reciept."' ";
    $sql .="AND rank = '".$logged_user->rank."' ";
  }
  if ($print_bill) {
    $sql .="WHERE print_bill = '".$print_bill."' ";
    $sql .="AND rank = '".$logged_user->rank."' ";
  }
  if ($menu) {
    $sql .="WHERE menu = '".$menu."' ";
    $sql .="AND rank = '".$logged_user->rank."' ";
  }
  if ($categories) {
    $sql .="WHERE categories = '".$categories."' ";
    $sql .="AND rank = '".$logged_user->rank."' ";
  }
  if ($cashier) {
    $sql .="WHERE cashier = '".$cashier."' ";
    $sql .="AND rank = '".$logged_user->rank."' ";
  }
  if ($price_plan) {
    $sql .="WHERE price_plan = '".$price_plan."' ";
    $sql .="AND rank = '".$logged_user->rank."' ";
  }
  if ($loyalty) {
    $sql .="WHERE loyalty = '".$loyalty."' ";
    $sql .="AND rank = '".$logged_user->rank."' ";
  }
  if ($audit) {
    $sql .="WHERE audit = '".$audit."' ";
    $sql .="AND rank = '".$logged_user->rank."' ";
  }
  if ($business_expenses) {
    $sql .="WHERE business_expenses = '".$business_expenses."' ";
    $sql .="AND rank = '".$logged_user->rank."' ";
  }
  if ($store) {
    $sql .="WHERE store = '".$store."' ";
    $sql .="AND rank = '".$logged_user->rank."' ";
  }
   if ($company_settings) {
    $sql .="WHERE company_settings = '".$company_settings."' ";
    $sql .="AND rank = '".$logged_user->rank."' ";
  }
   if ($end_business_day) {
    $sql .="WHERE end_business_day = '".$end_business_day."' ";
    $sql .="AND rank = '".$logged_user->rank."' ";
  }
    if ($adjust_stock) {
    $sql .="WHERE adjust_stock = '".$adjust_stock."' ";
    $sql .="AND rank = '".$logged_user->rank."' ";
  }
    if ($approve_stock) {
    $sql .="WHERE approve_stock = '".$approve_stock."' ";
    $sql .="AND rank = '".$logged_user->rank."' ";
  }
     if ($delete_stock) {
    $sql .="WHERE delete_stock = '".$delete_stock."' ";
    $sql .="AND rank = '".$logged_user->rank."' ";
  }
     if ($discount) {
    $sql .="WHERE discount = '".$discount."' ";
    $sql .="AND rank = '".$logged_user->rank."' ";
  }
    if ($void) {
    $sql .="WHERE void = '".$void."' ";
    $sql .="AND rank = '".$logged_user->rank."' ";
  }
     if ($bad_item_report) {
    $sql .="WHERE bad_item_report = '".$bad_item_report."' ";
    $sql .="AND rank = '".$logged_user->rank."' ";
  }
     if ($menu_update_report) {
    $sql .="WHERE menu_update_report = '".$menu_update_report."' ";
    $sql .="AND rank = '".$logged_user->rank."' ";
  }
    if ($store_update_report) {
    $sql .="WHERE store_update_report = '".$store_update_report."' ";
    $sql .="AND rank = '".$logged_user->rank."' ";
  } 

if ($send_message) {
    $sql .="WHERE send_message = '".$send_message."' ";
    $sql .="AND rank = '".$logged_user->rank."' ";
  }        
  // print $sql;
   $result = mysqli_query($db,$sql);
   $row = mysqli_fetch_assoc($result);
   mysqli_free_result($result);
   return $row;                                       
}

  public static function clear_debt($tracking_no)
  {
    global $db;
    global $session;
      $sql = "SELECT * FROM debtors WHERE tracking_no = '".$db->escape_string($tracking_no)."' ";
      $sql .= "AND debt_cleared = '1' ";
      // print  $sql;
      $result = $db->query($sql);
      $result_row = $result->fetch_assoc();
  
  if ($result->num_rows >= 1) {
    $session->message('Sorry this debt has already been cleared');
    Kwed::kw_redirect_to(Kwed::url_for("/biz/cashier.php"));
  }
  }

  public static function check_bill($tracking_no)
  {
    global $db;

    $sql = "SELECT * FROM bill WHERE tracking_code = '".Kwed::e($tracking_no)."' ";

    $result = $db->query($sql);

    return $result;

  }

}