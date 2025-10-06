<?php



class StoreDelete extends DatabaseObject {

  static protected $db_columns = ["id"];

  static protected $table_name="store_delete";



  public $id;
  
  public $product_name;
  public $price;
  public $date_only;
  public $time_only;
  public $user_id;
  public $id_number;

}



