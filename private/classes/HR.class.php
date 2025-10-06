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



class HR extends DatabaseObject {
  static protected $db_columns = ["id",  "full_name",  "phone", "department",  "salary",  "salary_type", "home_address",  "guarantor", "guarantor_phone", "guarantor_address", "date_hired",'img'];

  static protected $table_name="biodata";

  public const SALARY_TYPE = ['Daily','3 days','Weekly','2 Weeks','Monthly'];

  public const DEPARTMENT = ['Bar','Manager','Receptionist','Gate Man'];

public $id;
public $full_name;
public $phone;
public $department;
 public $salary;
 public $salary_type;
 public $home_address;
 public $guarantor;
 public $guarantor_phone;
public $guarantor_address;
public $date_hired;
public $img;


    public function __construct($args=[]){


      $this->full_name = $args['full_name'] ?? '';
      $this->phone = $args['phone'] ?? '';
      $this->department = $args['department'] ?? '';
      $this->salary = $args['salary'] ?? '';
      $this->salary_type = $args['salary_type'] ?? '';
      $this->home_address = $args['home_address'] ?? '';
      $this->guarantor = $args['guarantor'] ?? '';
      $this->guarantor_phone = $args['guarantor_phone'] ?? '';
      $this->guarantor_address = $args['guarantor_address'] ?? '';
      $this->date_hired = $args['date_hired'] ?? '';
      $this->img = $args['img'] ?? '';
    }

    protected function validate()
    {
      $this->errors = [];
      if(Kwed::is_blank( $this->full_name)) {
        $this->errors[] = "fullname Name cannot be blank.";
      }elseif(!Kwed::has_length( $this->full_name, ['min' => 1, 'max' => 50])) {
        $this->errors[] = "fullname Name must be between 2 and 50 characters.";
      }
      if(Kwed::is_blank( $this->phone)) {
        $this->errors[] = "phone cannot be blank.";
      }elseif(!Kwed::has_length( $this->phone, ['min' => 9, 'max' => 12])) {
        $this->errors[] = "phone must be between 10 and 11 characters.";
      }
      return $this->errors;
    }
}
