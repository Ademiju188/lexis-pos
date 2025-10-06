<?php

class Voided extends DatabaseObject
{

    protected static $db_columns = ["id", "product_id", "tracking_no", "reason", "user_id", "date_only", "time_only", 'qty', 'customer_name', 'customer_mobile'];

    protected static $table_name = "void";

    public $id;

    public $product_id;
    public $tracking_no;
    public $reason;
    public $user_id;
    public $date_only;
    public $time_only;
    public $qty;
    public $waiter_id;
    public $customer_name;
    public $customer_mobile;

}