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



class Site extends DatabaseObject
{
    static protected $db_columns = [
        "id",
        "company_name",
        "phone",
        "company_address",
        "owner_name",
        'vat',
        'license_key',
        'logo',
        'selling_point',
        'send_sms',
        'docket',
        'payment_aggregator',
        'service_charge',
        'department_name',
        'service_charge_type',
        'consumer_tax',
        'waiter_price',

        'happy_hour',
        'hh_status',
        'hh_start_time',
        'hh_end_time',
        'barcode',
        'waiter_biometric',
        'premium_hour',
        'ph_status',
        'ph_start_time',
        'ph_end_time',
    ];

    static protected $table_name = "site_settings";

    public $id;
    public $company_name;
    public $phone;
    public $company_address;
    public $owner_name;
    public $vat;
    public $license_key;
    public $logo;
    public $selling_point;
    public $send_sms;
    public $docket;
    public $payment_aggregator;
    public $service_charge;
    public $department_name;
    public $service_charge_type;
    public $consumer_tax;
    public $waiter_price;

    public $happy_hour;
    public $hh_status;
    public $hh_start_time;
    public $hh_end_time;
    public $barcode;
    public $waiter_biometric;

    public $premium_hour;
    public $ph_status;
    public $ph_start_time;
    public $ph_end_time;

    public function __construct($args = [])
    {
        $this->company_name = $args['company_name'] ?? '';
        $this->phone = $args['phone'] ?? '';
        $this->company_address = $args['company_address'] ?? '';
        $this->owner_name = $args['owner_name'] ?? '';
        $this->license_key = $args['license_key'] ?? '';
        $this->vat = $args['vat'] ?? '';
        $this->service_charge = $args['service_charge'] ?? '';
        $this->logo = $args['logo'] ?? 'default.png';
        $this->selling_point = $args['selling_point'] ?? 'store';
        $this->send_sms = $args['send_sms'] ?? '0';
        $this->docket = $args['docket'] ?? '0';
        $this->department_name = $args['department_name'] ?? '';
        $this->payment_aggregator = $args['payment_aggregator'] ?? 'waiter';
        $this->service_charge_type = $args['service_charge_type'] ?? 'amount';
        $this->consumer_tax = $args['consumer_tax'] ?? 0;
        $this->waiter_price = $args['waiter_price'] ?? 0;
        $this->waiter_biometric = $args['waiter_biometric'] ?? 0;
        $this->hh_status = $args['hh_status'] ?? 0;
        $this->happy_hour = $args['happy_hour'] ?? NULL;
        $this->hh_start_time = $args['hh_start_time'] ?? NULL;
        $this->hh_end_time = $args['hh_end_time'] ?? NULL;
        $this->barcode = $args['barcode'] ?? 0;
        $this->premium_hour = $args['premium_hour'] ?? 0;
        $this->ph_status = $args['ph_status'] ?? 0;
        $this->ph_start_time = $args['ph_start_time'] ?? NULL;
        $this->ph_end_time = $args['ph_end_time'] ?? NULL;
    }

    protected function validate()
    {
        $this->errors = [];
        if (Kwed::is_blank($this->company_name)) {
            $this->errors[] = "Company Name cannot be blank.";
        } elseif (!Kwed::has_length($this->company_name, ['min' => 1, 'max' => 305])) {
            $this->errors[] = "Company Name must be between 10 and 300 characters.";
        }
        if (Kwed::is_blank($this->phone)) {
            $this->errors[] = "Company phone cannot be blank.";
        } elseif (!Kwed::has_length($this->phone, ['min' => 1, 'max' => 305])) {
            $this->errors[] = "Company phone must be between 10 and 300 characters.";
        }
        if (Kwed::is_blank($this->owner_name)) {
            $this->errors[] = "owner name cannot be blank.";
        }
        return $this->errors;
    }
}
