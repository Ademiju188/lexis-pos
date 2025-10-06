<?php



class TransferReport extends DatabaseObject {

  static protected $db_columns = ["id","product_id",  "tracking_no", "receiver_table",  "user_id", "date_only", "time_only",'qty','sender_table'   ];

  static protected $table_name="transfer_report";



  public $id;

public $product_id;
public $tracking_no;
public $sender_table;
public $receiver_table;
public $user_id;
public $date_only;
public $time_only;
public $qty;
public $waiter_id;




}



