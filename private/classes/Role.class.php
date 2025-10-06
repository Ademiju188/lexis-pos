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



class Role extends DatabaseObject {
  static protected $db_columns = ['id',
"user",
"dashboard",
"waiter_sales",
"bar_sales",
"kitchen_sales",
"sales_analysis",
"business_expenses",
"voided_items",
"sales_by_item",
"store_open_close",
"store_inflow",
"store_outflow",
"store_level",
"table_tracking",
"table_tracking_history",
"category",
"sub_category",
"shop",
"store",
"bill",
"receipt",
"receive_cash",
"debtors",
"new_expenses",
"all_expenses",
"create_user",
"config_app",
"end_day"];
  static protected $table_name="privs";

    public $id;

public $user;
public $dashboard;
public $waiter_sales;
public $bar_sales;
public $kitchen_sales;
public $sales_analysis;
public $business_expenses;
public $voided_items;
public $sales_by_item;
public $store_open_close;
public $store_inflow;
public $store_outflow;
public $store_level;
public $table_tracking;
public $table_tracking_history;
public $category;
public $sub_category;
public $shop;
public $store;
public $bill;
public $receipt;
public $receive_cash;
public $debtors;
public $new_expenses;
public $all_expenses;
public $create_user;
public $config_app;
public $end_day;


    static function find_by_limit($limit,$option=[]){
      $visible = $option['visible'] ?? false;
      $sql ="SELECT * FROM ".static::$table_name ." ";
      if ($visible) {
        $sql .=" WHERE visible = true ";
      }
      $sql .=" ORDER BY id DESC LIMIT ";
      $sql .= "{$limit}" ;
      return static::find_by_sql($sql) ;
    }

    public function __construct($args=[]){

      $this->user = $args['user'] ?? '';
      $this->dashboard = $args['dashboard'] ?? '';
      $this->waiter_sales = $args['waiter_sales'] ?? '';
      $this->bar_sales = $args['bar_sales'] ?? '';
      $this->kitchen_sales = $args['kitchen_sales'] ?? '';
      $this->sales_analysis = $args['sales_analysis'] ?? '';
      $this->business_expenses = $args['business_expenses'] ?? '';
      $this->voided_items = $args['voided_items'] ?? '';
      $this->sales_by_item = $args['sales_by_item'] ?? '';
      $this->store_open_close = $args['store_open_close'] ?? '';
      $this->store_inflow = $args['store_inflow'] ?? '';
      $this->store_outflow = $args['store_outflow'] ?? '';
      $this->store_level = $args['store_level'] ?? '';
      $this->table_tracking = $args['table_tracking'] ?? '';
      $this->table_tracking_history = $args['table_tracking_history'] ?? '';
      $this->category = $args['category'] ?? '';
      $this->sub_category = $args['sub_category'] ?? '';
      $this->shop = $args['shop'] ?? '';
      $this->store = $args['store'] ?? '';
      $this->bill = $args['bill'] ?? '';
      $this->receipt = $args['receipt'] ?? '';
      $this->receive_cash = $args['receive_cash'] ?? '';
      $this->debtors = $args['debtors'] ?? '';
      $this->new_expenses = $args['new_expenses'] ?? '';
      $this->all_expenses = $args['all_expenses'] ?? '';
      $this->create_user = $args['create_user'] ?? '';
      $this->config_app = $args['config_app'] ?? '';      
      $this->end_day = $args['end_day'] ?? '';      
    }

    public static function allow($column)
    {
      
      global $logged_user;

      global $session;
        
        $sql = "SELECT ".$column." FROM ".static::$table_name." ";

        $sql .= "WHERE user  = '".self::$db->escape_string($logged_user->rank)."' ";

        $sql .= "AND ".$column." = '1' ";

        // print $sql;
        $result = self::$db->query($sql);

        $row = $result->fetch_assoc();

        if (!$row) {
          $session->message("Access Denied.");
          return Kwed::redirect_to(Kwed::url_for("/"));
        }
      
    } 

        public static function check($column)
    {
      
      global $logged_user;

      global $session;
        
        $sql = "SELECT ".$column." FROM ".static::$table_name." ";

        $sql .= "WHERE user  = '".self::$db->escape_string($logged_user->rank)."' ";

        $sql .= "AND ".$column." = '1' ";

        // print $sql;
        $result = self::$db->query($sql);

        $row = $result->fetch_assoc();

        return $row[$column] ?? 0;
      
    } 


    public static function find_by_rank()
    {
      
      global $logged_user;
        
        $sql = "SELECT * FROM ".static::$table_name." ";

        $sql .= "WHERE user  = '".self::$db->escape_string($logged_user->rank ?? '')."' ";

        // print $sql;

          $obj_array = static::find_by_sql($sql);

          if (!empty($obj_array)) {
              return array_shift($obj_array);
          }else {
            return false;
          }
      
    }         
}
