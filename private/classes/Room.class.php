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


class Room extends DatabaseObject {
  static protected $db_columns = ["id",  "name",'cat_id'  ];
  static protected $table_name="rooms";
    public $id;
    public $name;
    public $cat_id;


    public function __construct($args=[]){
      global $logged_user;
      $this->name = $args['name'] ?? '';

      $this->cat_id = $args['cat_id'] ?? '';

    }

    static public function find_by_name($name,$option=[])
  {
    $visible = $option['visible'] ?? false;
    $sql ="SELECT * FROM ".static::$table_name ." ";
    $sql .="WHERE name = '".self::$db->escape_string($name)."' ";
      $obj_array = static::find_by_sql($sql);

      if (!empty($obj_array)) {
          return array_shift($obj_array);
      }else {
        return false;
      }
  }


    static public function find_by_catid($id)
  {

    $sql ="SELECT * FROM ".static::$table_name ." ";
    $sql .="WHERE cat_id = '".self::$db->escape_string($id)."' ";
    return static::find_by_sql($sql);

  }


  static function find_by_status($option=[]){
    
    $status = $option['status'] ?? FALSE; 

    $sql ="SELECT * FROM ".static::$table_name ." ";
    
    if ($status) {
      $sql .="WHERE in_use = '".self::$db->escape_string($status)."' ";
    }
   
    // print $sql;
    return static::find_by_sql($sql) ;
  }

    protected function validate()
    {
      $this->errors = [];
      if(Kwed::is_blank( $this->name)) {
        $this->errors[] = "Category Name cannot be blank.";
      }elseif(!Kwed::has_length( $this->name, ['min' => 1, 'max' => 305])) {
        $this->errors[] = "Room Category Name must be between 2 and 300 characters.";
      }

      return $this->errors;
    }

}
