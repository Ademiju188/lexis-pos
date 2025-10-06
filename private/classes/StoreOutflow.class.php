<?php



class StoreOutflow extends DatabaseObject {

  static protected $db_columns = ["id","product_id","qty","user_id","date_only","time_only",'destination','before_qty','after_qty'];

  static protected $table_name="store_outflow";



  public $id;
  public $product_id;
  public $qty;
  public $user_id;
  public $date_only;
  public $time_only;
  public $destination;
  public $before_qty;
  public $after_qty;



    public function __construct($args=[]){

      global $logged_user;

      global $date_only;

      global $time_only;

      $this->qty = $args['qty'] ?? '';

      $this->product_id = $args['product_id'] ?? '';

      $this->user_id = $logged_user->id;

      $this->date_only = $date_only;

      $this->time_only = $time_only;

      $this->destination = $args['destination'] ?? '';

      $this->before_qty = $args['before_qty'] ?? '';

      $this->after_qty =  $args['after_qty'] ?? '';      


    }



    protected function validate()

    {

      $this->errors = [];

      if(Kwed::is_blank( $this->qty)) {

        $this->errors[] = "Product Name cannot be blank.";

      }
      if(!is_numeric( $this->qty)) {

        $this->errors[] = "Enter a valid Quantity.";

      }          

      return $this->errors;

    }
}



