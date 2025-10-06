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



class Transaction extends DatabaseObject {

  static protected $table_name="transactions";

  static protected $db_columns = ["id", "product_id", "qty_sold", "sold_by",  "tracking_no",  "table_no", "seen", "served", "sent", "date_only",  "time_only",'total_amount','profit'];

public $id;
public $product_id;
public $qty_sold;
public $sold_by;
public $tracking_no;
public $table_no;
public $seen;
public $served;
public $day_token;
public $sent;
public $date_only;
public $time_only;
public $total_amount;
public $profit;


    public static function order_sent($option=[])
    {
      
      $sent = $option['sent'] ?? FALSE;

      $track_no = $option['track_no'] ?? FALSE;

      $product_id = $option['product_id'] ?? FALSE;

      $sql = "SELECT * FROM ".static::$table_name ." ";

      $sql .= "WHERE sent = '".self::$db->escape_string($sent)."' ";

      if ($track_no) {
        $sql .= "AND tracking_no = '".self::$db->escape_string($track_no)."' ";
      }

      if ($product_id) {
        $sql .= "AND product_id = '".self::$db->escape_string($product_id)."' ";
      }

    // PRINT $sql;

      return static::find_by_sql($sql) ;

    }

  static public function find_by_tracking_no($tracking_no)

  {

    $sql ="SELECT * FROM  " .static::$table_name ." ";

    $sql .="WHERE tracking_no = '".self::$db->escape_string($tracking_no)."' ";

    // print $sql;

      $obj_array = static::find_by_sql($sql);



      if (!empty($obj_array)) {

          return array_shift($obj_array);

      }else {

        return false;

      }

  }  

  static public function find_by_tracking_all($tracking_no)

  {

    $sql ="SELECT * FROM  " .static::$table_name ." ";

    $sql .="WHERE tracking_no = '".self::$db->escape_string($tracking_no)."' ";

    // print $sql;

      return static::find_by_sql($sql);

  } 

    static public function sum_transaction($tracking_no)

  {

    $sql ="SELECT SUM(total_amount) AS total_amount  FROM  " .static::$table_name ." ";

    $sql .="WHERE tracking_no = '".self::$db->escape_string($tracking_no)."' ";

// print $sql;
    $result = self::$db->query($sql);

    $row = $result->fetch_assoc();

    return $row;;

  }       


     static public function find_by_track_number($tracking_code)
  {

    $sql ="SELECT * FROM  " .static::$table_name ." ";
    $sql .="WHERE tracking_no = '".self::$db->escape_string($tracking_code)."' ";

      $obj_array = static::find_by_sql($sql);

      if (!empty($obj_array)) {
          return array_shift($obj_array);
      }else {
        return false;
      }
  }  
}
