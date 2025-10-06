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

class TempReq extends DatabaseObject
{

    protected static $table_name = "temp_req";

    protected static $db_columns = ["id", "product_id",	"qty_requested",	"qty_release",	"sent",	"status",	"user_id",	"admin_id",	"date_only",	"time_only", "serial"];

    public $id;
public $product_id;
public $qty_requested;
public $qty_release;
public $sent;
public $status;
public $user_id;
public $admin_id;
public $date_only;
public $time_only;
public $serial;

    public static function find_by_tracking_no($tracking_no)
    {

        $sql = "SELECT * FROM  " . static::$table_name . " ";

        $sql .= "WHERE tracking_no = '" . self::$db->escape_string($tracking_no) . "' ";

        // print $sql;

        $obj_array = static::find_by_sql($sql);

        if (!empty($obj_array)) {

            return array_shift($obj_array);

        } else {

            return false;

        }

    }

    public static function find_by_serial_all($serial)
    {

        $sql = "SELECT * FROM  " . static::$table_name . " ";

        $sql .= "WHERE serial = '" . self::$db->escape_string($serial) . "' ";

        return static::find_by_sql($sql);

    }

}