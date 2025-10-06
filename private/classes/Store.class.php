<?php



class Store extends DatabaseObject
{

    static protected $db_columns = ["id", "name", "id_number", "selling_price", "cost_price", "re_order", 'stock_in', 'cat_id', 'subcat_id', 'file', 'barcode_image'];

    static protected $table_name = "store";

    //Configure the databases here 
    public const SHOPS = ["STORE" => 1, "CLUB" => 2];
    //Configure the database here 
    // public const BRANCH = [1 => 'store', 2 => 'club'];

    public const DB_NAME = ['store', 'lounge'];
    public const DB_PASSWORD = "";
    public const DB_USER = ['root', 'root'];

    // End of Configuration!

    public $id;
    public $id_number;
    public $name;
    public $selling_price;
    public $cost_price;
    public $re_order;
    public $stock_in;
    public $cat_id;
    public $subcat_id;
    public $file;
    public $barcode_image;

    public function __construct($args = [])
    {

        global $logged_user;

        $this->name = $args['name'] ?? '';

        $this->id_number = $args['id_number'] ?? '';

        $this->selling_price = $args['selling_price'] ?? '';

        $this->cost_price = $args['cost_price'] ?? '';

        $this->re_order = $args['re_order'] ?? '';

        $this->stock_in = $args['stock_in'] ?? '';

        $this->cat_id = $args['cat_id'] ?? '';

        $this->subcat_id = $args['subcat_id'] ?? '';

        $this->file = $args['file'] ?? '';
        $this->barcode_image = $args['barcode_image'] ?? NULL;
    }



    protected function validate()
    {

        $this->errors = [];

        if (Kwed::is_blank($this->name)) {

            $this->errors[] = "Product Name cannot be blank.";
        } elseif (!Kwed::has_length($this->name, ['min' => 1, 'max' => 50])) {

            $this->errors[] = "Product Name must be between 2 and 50 characters.";
        }

        if (Kwed::is_blank($this->cost_price)) {

            $this->errors[] = "Cost Price cannot be blank.";
        } elseif (!is_numeric($this->cost_price)) {

            $this->errors[] = "Please Enter a valid cost price.";
        } elseif ($this->cost_price == "0.00") {

            $this->errors[] = "Please Enter a valid cost price.";
        }

        if (Kwed::is_blank($this->selling_price)) {

            $this->errors[] = "Normal Price cannot be blank.";
        } elseif ($this->selling_price == "0.00") {

            $this->errors[] = "Please Enter a valid Normal price.";
        } elseif (!is_numeric($this->selling_price)) {

            $this->errors[] = "Please Enter a valid Normal price.";
        }

        if (Kwed::is_blank($this->re_order)) {

            $this->errors[] = "Re Order Level cannot be blank.";
        } elseif (!is_numeric($this->re_order)) {

            $this->errors[] = "Re Order must be Numeric.";
        }

        if (Kwed::is_blank($this->stock_in)) {

            $this->errors[] = "Stock In Name cannot be blank.";
        } elseif ($this->stock_in == "0") {

            // $this->errors[] = "Stock in must be greater than 0.";

        } elseif (!is_numeric($this->stock_in)) {

            $this->errors[] = "Stock In must be Numeric.";
        }

        if (Kwed::is_blank($this->cat_id)) {

            $this->errors[] = "Category  cannot be blank.";
        }

        if (Kwed::is_blank($this->subcat_id)) {

            $this->errors[] = "Sub category cannot be blank.";
        }

        return $this->errors;
    }


    static public function find_by_name($name)
    {


        $sql = "SELECT * FROM  " . static::$table_name . " ";

        $sql .= "WHERE name = '" . self::$db->escape_string(trim($name)) . "' ";

        // print $sql;

        $obj_array = static::find_by_sql($sql);



        if (!empty($obj_array)) {

            return array_shift($obj_array);
        } else {

            return false;
        }
    }

    static public function find_by_idnumber($id)
    {


        $sql = "SELECT * FROM  " . static::$table_name . " ";

        $sql .= "WHERE id_number = '" . self::$db->escape_string(trim($id)) . "' ";

        // print $sql;

        $obj_array = static::find_by_sql($sql);



        if (!empty($obj_array)) {

            return array_shift($obj_array);
        } else {

            return false;
        }
    }

    static public function find_by_sub_cat_all($id)
    {


        $sql = "SELECT * FROM  " . static::$table_name . " ";

        $sql .= "WHERE subcat_id = '" . self::$db->escape_string(trim($id)) . "' ";

        // print $sql;

        return static::find_by_sql($sql);
    }

    static public function find_by_cat_all($id)
    {


        $sql = "SELECT * FROM  " . static::$table_name . " ";

        $sql .= "WHERE cat_id = '" . self::$db->escape_string(trim($id)) . "' ";

        // print $sql;

        return static::find_by_sql($sql);
    }


    static public function find_by_idnumb($id)
    {


        $sql = "SELECT * FROM  " . static::$table_name . " ";

        $sql .= "WHERE id_number = '" . self::$db->escape_string(trim($id)) . "' ";

        // print $sql;

        $obj_array = static::find_by_sql($sql);



        if (!empty($obj_array)) {

            return array_shift($obj_array);
        } else {

            return false;
        }
    }
}
