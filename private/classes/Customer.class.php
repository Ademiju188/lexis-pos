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



class Customer extends DatabaseObject {
  static protected $db_columns = ["id",  "name", "phone", "address", "last_tracking_no",  "date_registered", "time_registered" ];

  static protected $table_name="customers";

public $id;
public $name;
public $phone;
public $address;
public $last_tracking_no;
public $date_registered;
public $time_registered;

    public function __construct($args=[]){

        global $date_only;

        global $time_only;

      $this->name = $args['name'] ?? '';
      $this->phone = $args['phone'] ?? '';
      $this->address = $args['address'] ?? '';
      $this->last_tracking_no = $args['last_tracking_no'] ?? '';
      $this->date_registered = $date_only;
      $this->time_registered = $time_only;
    }

    protected function validate()
    {
      $this->errors = [];
      if(Kwed::is_blank( $this->name)) {
        $this->errors[] = "Customer Name cannot be blank.";
      }elseif(!Kwed::has_length( $this->name, ['min' => 1, 'max' => 50])) {
        $this->errors[] = "Customer Name must be between 2 and 50 characters.";
      }
      if(Kwed::is_blank( $this->phone)) {
        $this->errors[] = "phone cannot be blank.";
      }elseif(!Kwed::has_length( $this->phone, ['min' => 9, 'max' => 12])) {
        $this->errors[] = "phone must be between 10 and 11 characters.";
      }
      return $this->errors;
    }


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
