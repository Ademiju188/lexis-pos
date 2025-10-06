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

//Connecting the database
class Database
{
    const RETRY_LIMIT = 3;
    
    public static function db_connect()
    {
        $attempts = 0;
        $connection = null;

        while ($attempts < self::RETRY_LIMIT) {
            $connection = new mysqli(
                Db_Credentials::set_locahost(),
                Db_Credentials::set_username(),
                Db_Credentials::set_password(),
                Db_Credentials::set_Dbname()
            );
            
            $error = self::confirm_db_connect($connection);

            if (!$error) {
                break;
            } elseif ($error->connect_errno == 1203) {
                $attempts++;
                sleep(5);
            } else {
                exit("Database connection failed: " . $error->connect_error);
            }
        }

        if ($attempts == self::RETRY_LIMIT) {
            exit("Database connection failed after multiple attempts.");
        }

        return $connection;
    }

    // confirm Database Connection
    // Confirm Database Connection and return error if any
    public static function confirm_db_connect($connection)
    {
        if ($connection->connect_errno) {
            return $connection;
        }
        return null;
    }

    // disconnect from database
    public static function db_disconnect($connection)
    {
        if (isset($connection)) {
            $connection->close();
        }
    }
}