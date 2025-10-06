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



class Message extends DatabaseObject {
  static protected $db_columns = ['id','name',	'email',
  	         'contact_method','heard_aboutme','budget','completion_date',
             'description','newsletter','yoursite'];
  static protected $table_name="message";

    public $id;
	  public $name;
  	public $email;
    public $contact_method;
    public $heard_aboutme;
    public $budget;
    public $completion_date;
    public $description;
  	public $newsletter;
    public $yoursite;

    public const COMPLETION_DATE = ['As soon as possible','2 weeks', '4 weeks', '6 weeks', '8 weeks', '10 weeks', '12 weeks','Not sure'];

    static function find_by_limit($limit,$option=[]){
      $visible = $option['visible'] ?? false;
      $sql ="SELECT * FROM ".static::$table_name ." ";
      if ($visible) {
        $sql .=" WHERE visible = true ";
      }
      $sql .=" ORDER BY id DESC LIMIT ";
      $sql .= "{$limit}" ;
      return static::find_by_sql($sql) ;
    }

    public function __construct($args=[]){
      $this->name = $args['name'] ?? '';
      $this->email = $args['email'] ?? '';
      $this->contact_method = $args['contact_method'] ?? '';
      $this->heard_aboutme = $args['heard_aboutme'] ?? '';
      $this->budget = $args['budget'] ?? '';
      $this->completion_date = $args['completion_date'] ?? '';
      $this->description = $args['description'] ?? '';
      $this->newsletter = $args['newsletter'] ?? '';
      $this->yoursite = $args['yoursite'] ?? '';
    }

    protected function validate()
    {
      $this->errors = [];
      if(Kwed::is_blank( $this->name)) {
        $this->errors[] = "Name cannot be blank.";
      }elseif(!Kwed::has_length( $this->name, ['min' => 3, 'max' => 100])) {
        $this->errors[] = "Name must be between 4 and 100 characters.";
      }

      if(Kwed::is_blank( $this->email)) {
        $this->errors[] = "Email cannot be blank";
      }elseif(!Kwed::has_length( $this->email, ['min' => 5, 'max' => 150])) {
        $this->errors[] = "Email must be between 5 and 150 characters.";
      }elseif(!Kwed::has_valid_email_format($this->email)) {
        $this->errors[] = "Please Enter a valid email address.";
      }

      if(Kwed::is_blank( $this->contact_method)) {
        $this->errors[] = "Contact method cannot be blank";
      }elseif(!Kwed::has_length( $this->contact_method, ['min' => 5, 'max' => 150])) {
        $this->errors[] = "Contact method must be between 5 and 150 characters.";
      }
      if(Kwed::is_blank( $this->budget)) {
        $this->errors[] = "Budget cannot be blank";
      }elseif(!Kwed::has_length( $this->budget, ['min' => 2, 'max' => 10])) {
        $this->errors[] = "budget must be between 2 and 10 characters.";
      }
      if(Kwed::is_blank( $this->completion_date)) {
        $this->errors[] = "Please Select a Completion Date ";
      }elseif(!Kwed::has_length( $this->completion_date, ['min' => 5, 'max' => 150])) {
        $this->errors[] = "Completion Date must be between 5 and 150 characters.";
      }
      $visible_str = (string)  $this->completion_date;
      if(Kwed::is_blank( $this->description)) {
        $this->errors[] = "Description Date cannot be blank";
      }
      elseif(!Kwed::has_inclusion_of($visible_str, ['As soon as possible','2 weeks', '4 weeks', '6 weeks', '8 weeks', '10 weeks', '12 weeks','Not sure'])) {
              $this->errors[] = "There was an error with Completion Date.";
            }

      // visible
      // Make sure we are working with a string
      $newsletter_str = (string)  $this->newsletter;
      if(!Kwed::has_inclusion_of($newsletter_str, ["0","1"])) {
        $this->errors[] = "Newsletter must be true or false.";
      }
      return $this->errors;
    }
}
