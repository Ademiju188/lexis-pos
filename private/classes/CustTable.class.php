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



class CustTable extends DatabaseObject {
  static protected $db_columns = ["id", "table_no", "assigned_to",  "in_use","tracking_no"];
  static protected $table_name="customers_table";


    
    public $id; 
    public $table_no;   
    public $assigned_to;    
    public $in_use;
    public $tracking_no;


    public static function find_by_tracking_no($option=[])
    {
        $tracking_no = $option['tracking_no'] ?? FALSE;

        $user = $option['user'] ?? FALSE;        
        
        $sql = "SELECT * FROM ".static::$table_name." ";

    $sql .= "WHERE tracking_no  = '".self::$db->escape_string($tracking_no)."' ";

    $sql .= "AND assigned_to = '".self::$db->escape_string($user)."' ";

    // print $sql;

    return static::find_by_sql($sql);  
    }



    public static function find_active()
    {     
        
        $sql = "SELECT * FROM ".static::$table_name." ";

        $sql .= "WHERE in_use  = '1' ";

    // print $sql;

    return static::find_by_sql($sql);  
    }    

    public static function find_active_single($table_no)
    {
      
        
        $sql = "SELECT * FROM ".static::$table_name." ";

        $sql .= "WHERE table_no  = '".self::$db->escape_string($table_no)."' ";

        $sql .= "AND in_use = '1' ";

        // print $sql;

          $obj_array = static::find_by_sql($sql);

          if (!empty($obj_array)) {
              return array_shift($obj_array);
          }else {
            return false;
          }
      
    } 

    public static function find_by_tracking_no_single($option=[])
    {
        $tracking_no = $option['tracking_no'] ?? FALSE;

        $user = $option['user'] ?? FALSE;        
        
        $sql = "SELECT * FROM ".static::$table_name." ";

    $sql .= "WHERE tracking_no  = '".self::$db->escape_string($tracking_no)."' ";

    $sql .= "AND assigned_to = '".self::$db->escape_string($user)."' ";

    // print $sql;

      $obj_array = static::find_by_sql($sql);

      if (!empty($obj_array)) {
          return array_shift($obj_array);
      }else {
        return false;
      }
      
    }    

}

