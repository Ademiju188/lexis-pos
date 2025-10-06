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



class Debtor extends DatabaseObject {
  static protected $db_columns = ["id"];

  static protected $table_name="debt";

public $id;
public $amount;
public $tracking_no;
public $user_id;
public $given_to;
public $given_phone;
public $date_only;
public $time_only;
public $amount_paid;
public $cleared;
public $date_cleared;
public $time_cleared;
public $cleared_by;



  static public function find_by_phone($phone)

  {

    $sql ="SELECT * FROM  " .static::$table_name ." ";

    $sql .="WHERE phone = '".self::$db->escape_string($phone)."' ";

      $obj_array = static::find_by_sql($sql);



      if (!empty($obj_array)) {

          return array_shift($obj_array);

      }else {

        return false;

      }

  }


}
