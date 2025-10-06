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



class SubCategory extends DatabaseObject {

  static protected $db_columns = ["id",  "name",  "cat_id",'color'];

  static protected $table_name="sub_category";

    public $id;

    public $name;

    public $created_by;

    public $cat_id;

    public $color;




    public function __construct($args=[]){

      global $logged_user;

      $this->name = $args['name'] ?? '';

      $this->cat_id = $args['cat_id'] ?? '';

      $this->color = $args['color'] ?? '#3c8dbc;';


    }



    static public function find_by_name($name,$option=[])

  {


    $sql ="SELECT * FROM ".static::$table_name ." ";

    $sql .="WHERE name = '".self::$db->escape_string(trim($name))."' ";

    // print $sql;


      $obj_array = static::find_by_sql($sql);



      if (!empty($obj_array)) {

          return array_shift($obj_array);

      }else {

        return false;

      }

  }



    protected function validate()

    {

      $this->errors = [];

      if(Kwed::is_blank( $this->name)) {

        $this->errors[] = "Sub Category Name cannot be blank.";

      }elseif(!Kwed::has_length( $this->name, ['min' => 1, 'max' => 305])) {

        $this->errors[] = "Sub Category Name must be between 10 and 300 characters.";

      }

      if(Kwed::is_blank( $this->cat_id)) {

        $this->errors[] = "Category Name cannot be blank.";

      }     



      // if(Kwed::is_blank( $this->description)) {

      //   $this->errors[] = "Category Description cannot be blank";

      // }elseif(!Kwed::has_length( $this->description, ['min' => 1, 'max' => 15000])) {

      //   $errors[] = "Category Description must be between 20 and 15000 characters.";

      // }

      return $this->errors;

    }

  static public function find_by_sub_cat_name($name)
  {
    $sql ="SELECT * FROM  " .static::$table_name ." ";
    $sql .="WHERE name = '".self::$db->escape_string(trim($name))."' ";
  // print $sql;
      $obj_array = static::find_by_sql($sql);

      if (!empty($obj_array)) {
          return array_shift($obj_array);
      }else {
        return false;
      }
  }    

}

