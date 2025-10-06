<?php



class Auth extends DatabaseObject {

  static protected $db_columns = ["id","product_id","tracking_no","user_id","auth_by","date_only","time_only","sub_category","received","qty","voided_by" ];

  static protected $table_name="auth";



  public $id;
  public $product_id;
  public $tracking_no;
  public $user_id;
  public $auth_by;
  public $date_only;
  public $time_only;
  public $sub_category;
  public $received;
  public $qty;
  public $voided_by;




}



