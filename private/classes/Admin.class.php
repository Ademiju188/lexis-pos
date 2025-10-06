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





class Admin extends DatabaseObject

{


  static protected $db_columns = ["id","full_name","status","username","hashed_password","rank",'file'];

  static protected $table_name="users";



  public const RANK = ['Admin','Supervisor', 'Manager','Store','Waiter','Bar Man','Kitchen','Cashier','Cocktail Bar', 'Accountant'];


public $id;
public $full_name;
public $status;
public $username;
public $rank;
public $file;
protected $hashed_password;
public $password;
public $confirm_password;
public $tracking_no;
protected $password_required = true;


  public function __construct($args=[]){


    $this->full_name = $args['full_name'] ?? '';

    $this->username = $args['username'] ?? '';

    $this->password = $args['password'] ?? '';

    $this->confirm_password = $args['confirm_password'] ?? '';

    $this->rank = $args['rank'] ?? '';

    $this->file = $args['file'] ?? 'noimage.png';

    $this->status = $args['status'] ?? '0';

    $this->tracking_no = Kwed::random_number();


  }


  protected function set_hash_password()

  {

    $this->hashed_password = password_hash($this->password, PASSWORD_BCRYPT);

  }

  public function verify_password($password)

  {

    return password_verify($password,$this->hashed_password);

  }



  //Overiding and Create and Calling the Parent....

  protected function create()

  {

    $this->set_hash_password();

    return parent::create();

  }

  //Overiding and Update and Calling the Parent....

  protected function update()

  {

    if ($this->password != "") {

      $this->set_hash_password();

    }else {

      $this->password_required=false;

    }

    return parent::update();

  }



  // validate method for Admin class



  protected function validate() {

    $this->errors = [];



    if(Kwed::is_blank($this->full_name)) {

      $this->errors[] = "Full name cannot be blank.";

    } elseif (!Kwed::has_length($this->full_name, array('max' => 50))) {

      $this->errors[] = "Full Name  must be less than 50 characters.";

    }


    if(Kwed::is_blank($this->rank)) {

      $this->errors[] = "Rank cannot be blank.";

    }


     if(Kwed::is_blank($this->username)) {

       $this->errors[] = "Username cannot be blank.";

     } elseif (!Kwed::has_length($this->username, array('min' => 0, 'max' => 255))) {

       $this->errors[] = "Username must be between 3 and 255 characters.";

     }elseif (!Kwed::has_unique_admin_username($this->username,$this->id ?? 0)) {

       $this->errors[] = "Username already exist try another.";

     }
     elseif (!Kwed::has_valid_username($this->username)) {

      // $this->errors[] = "Username is in an incorrect format.";

    }



    if ($this->password_required) {

      if(Kwed::is_blank($this->password)) {

        $this->errors[] = "Password cannot be blank.";

      } elseif (!Kwed::has_length($this->password, array('min' => 1))) {

        $this->errors[] = "Password must contain 2 or more characters";

      }



      if(Kwed::is_blank($this->confirm_password)) {

        $this->errors[] = "Confirm password cannot be blank.";

      } elseif ($this->password !== $this->confirm_password) {

        $this->errors[] = "Password and confirm password must match.";

      }

    }





    return $this->errors;

  }



  static public function find_by_username($username)

  {

    $sql ="SELECT * FROM  " .static::$table_name ." ";

    $sql .="WHERE username = '".self::$db->escape_string($username)."' ";

      $obj_array = static::find_by_sql($sql);



      if (!empty($obj_array)) {

          return array_shift($obj_array);

      }else {

        return false;

      }

  }

}

