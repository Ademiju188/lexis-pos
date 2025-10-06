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



class Expenses extends DatabaseObject {
  static protected $db_columns = ["id",  'reason', 'amount',  'money_from',  'money_to',  'date_only', 'time_only'];

  static protected $table_name="business_expenses";

public $id;
public $reason;
public $amount;
public $money_from;
public $money_to;
public $date_only;
public $time_only;

    public function __construct($args=[]){


        global $date_only;

        global $time_only;

        global $logged_user;
          

      $this->reason = $args['reason'] ?? '';
      $this->amount = $args['amount'] ?? '';
      $this->money_from = $logged_user->id;
      $this->money_to = $args['money_to'] ?? '';
      $this->date_only = $date_only;
      $this->time_only = $time_only;
    }

    protected function validate()
    { 
      if(Kwed::is_blank( $this->reason)) {
        $this->errors[] = "Expenses Description Cannot be blank.";
      }
      if(Kwed::is_blank( $this->money_to)) {
        $this->errors[] = "Money Given to cannot be blank.";
      }
      return $this->errors;
    }

    static function find_today(){
    
    global $date_only;

    $sql ="SELECT * FROM ".static::$table_name ." ";

    $sql .="WHERE date_only = '".self::$db->escape_string($date_only)."' ";
   
    // print $sql;
    return static::find_by_sql($sql) ;
  }
}
