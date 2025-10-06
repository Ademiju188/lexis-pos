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



class Discount extends DatabaseObject
{
    static protected $db_columns = ["id", 'user_id', 'amount', 'tracking_no', 'date_only', 'time_only', 'waiter_id'];

    static protected $table_name = "discount";

    public $id;
    public $user_id;
    public $amount;
    public $tracking_no;
    public $date_only;
    public $time_only;
    public $waiter_id;


    static function find_today()
    {

        global $date_only;

        $sql = "SELECT * FROM " . static::$table_name . " ";

        $sql .= "WHERE date_only = '" . self::$db->escape_string($date_only) . "' ";

        // print $sql;
        return static::find_by_sql($sql);
    }

    public function applyIfHappyHourActive($happyHour, $transaction, $discountAmount, $date_only, $time_only, $siteinfo)
    {
        if (!$happyHour->isActive()) {
            return false;
        }

        if ($this->exists($transaction->tracking_no)) {
            return false; // Already exists, so do nothing
        }

        return $this->createDiscount([
            'user_id'     => $transaction->sold_by,
            'amount'      => $discountAmount,
            'tracking_no' => $transaction->tracking_no,
            'date_only'   => $date_only,
            'time_only'   => $time_only,
            'waiter_id'   => $transaction->sold_by,
        ]);
    }

    protected function exists($tracking_no)
    {
        global $db;

        $sql = "SELECT 1 FROM discount WHERE tracking_no = '" . mysqli_real_escape_string($db, $tracking_no) . "' LIMIT 1";
        $result = $db->query($sql);
        return $result->num_rows > 0;
    }

    protected function getTotalAmount($tracking_no)
    {
        global $db;
        $sql = "SELECT SUM(total_amount) as amount FROM temp_transactions WHERE tracking_no = '" . mysqli_real_escape_string($db, $tracking_no) . "'";
        $result = $db->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return $row['amount'];
        }

        return null;
    }

    protected function createDiscount($data)
    {
        global $db;

        $sql = "INSERT INTO discount (user_id, amount, tracking_no, date_only, time_only, waiter_id) VALUES (";
        $sql .= "'" . mysqli_real_escape_string($db, $data['user_id']) . "', ";
        $sql .= "'" . mysqli_real_escape_string($db, $data['amount']) . "', ";
        $sql .= "'" . mysqli_real_escape_string($db, $data['tracking_no']) . "', ";
        $sql .= "'" . mysqli_real_escape_string($db, $data['date_only']) . "', ";
        $sql .= "'" . mysqli_real_escape_string($db, $data['time_only']) . "', ";
        $sql .= "'" . mysqli_real_escape_string($db, $data['waiter_id']) . "'";
        $sql .= ")";

        return $db->query($sql);
    }
}
