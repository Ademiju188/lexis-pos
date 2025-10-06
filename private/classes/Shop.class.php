<?php



class Shop extends DatabaseObject {

  static protected $db_columns = ["id", "id_number",'stock_in','subcat_id'];

  static protected $table_name =  SELLING_POINT2;



  public $id;
  public $id_number;
  public $stock_in;
  public $subcat_id;



    public function __construct($args=[]){

      global $logged_user;

      $this->id_number = $args['id_number'] ?? '';

      $this->stock_in = $args['stock_in'] ?? '';

      $this->subcat_id = $args['subcat_id'] ?? '';



    }


    static public function find_by_sub_id($id)

  {

    $sql ="SELECT * FROM  ".SELLING_POINT2." ";

    $sql .="WHERE subcat_id = '".self::$db->escape_string(trim($id))."' ";

    $sql .= "AND stock_in > 0 ";

    // print $sql;

     return static::find_by_sql($sql);

  }

  static public function find_by_idnumb($id)

  {


    $sql ="SELECT * FROM  " .static::$table_name." ";

    $sql .="WHERE id_number = '".self::$db->escape_string(trim($id))."' ";

    // print $sql;

      $obj_array = static::find_by_sql($sql);



      if (!empty($obj_array)) {

          return array_shift($obj_array);

      }else {

        return false;

      }

  }


}
