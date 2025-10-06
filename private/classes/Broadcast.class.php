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


class Broadcast extends DatabaseObject {
  static protected $db_columns = ["id", "message",	"user_id",	"date_only",	"time_only",	"receiver"	  ];
  static protected $table_name="broadcast";
    public $id;
    public $message;
    public $user_id;
    public $date_only;
    public $time_only;
    public $receiver;



    public function __construct($args=[]){
      global $logged_user;
      global $date_only;
      global $time_only;

      $this->message = $args['message'] ?? '';
      $this->receiver = $args['receiver'] ?? '';
      $this->user_id = $logged_user->id;
      $this->date_only =  $date_only;
      $this->time_only = $time_only;
    }


    protected function validate()
    {
      $this->errors = [];
      if(Kwed::is_blank( $this->message)) {
        $this->errors[] = "Message cannot be blank.";
      }elseif(!Kwed::has_length( $this->message, ['min' => 3, 'max' => 255])) {
        $this->errors[] = "Message must be between 4 and 255 characters.";
      }

      return $this->errors;
    }

    static function find_by_receiver($date, $receiver, $option=[]){

    $user_id = $option['user_id'] ?? FALSE;

    $limit = $option['limit'] ?? FALSE;

    $sql ="SELECT * FROM ".static::$table_name ." ";

    $sql .= " WHERE date_only = '".Kwed::e($date)."' ";

    $sql .= "AND receiver = '".Kwed::e($receiver)."' ";

    $sql .="ORDER BY  id DESC ";
    // print $sql;
    return static::find_by_sql($sql) ;
  }    

}
