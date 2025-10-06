<?php


class VATServiceCharge extends DatabaseObject
{
    protected static $table_name = "vat_service_charges";
    protected static $db_columns = ["id", "user_id",  "tracking_no", "vat", 'service_charge', "user_id", "date", "time", "consumer_tax", 'type'];

    public $id;
    public $user_id;
    public $tracking_no;
    public $vat;
    public $service_charge;
    public $date;
    public $time;
    public $siteSettings;
    public $consumer_tax;
    public $type;

    public function __construct()
    {
        $business_day = Query::business_day();
        $date_only = Kwed::h($business_day['business_date']);
        $this->date = $date_only;
        $this->time = date('H:i:s');
        $this->siteSettings = (object) Site::find_by_id(1);
    }

    /**
     * Store VAT and Service Charge in the database.
     *
     * @param float|null $vat
     * @param float|null $serviceCharge
     * @return bool
     */
    public function store($vat, $serviceCharge, int $userId, string $tracking_no, $consumer_tax, $type = 'successful'): bool
    {
        global $db;

        try {
            $checkStmt = "SELECT COUNT(*) as count FROM `" . static::$table_name . "` WHERE `tracking_no` = '$tracking_no' AND `user_id` = '$userId'";
            $result = $db->query($checkStmt);
            $row = $result->fetch_assoc();

            if ($row['count'] > 0) {
                return false;
            }

            $stmt = "INSERT INTO `" . static::$table_name . "` (`user_id`, `vat`, `service_charge`, `tracking_no`, `service_type`, `consumer_tax`, `type`, `date`, `time`) VALUES ('$userId', '$vat', '$serviceCharge', '$tracking_no', '{$this->siteSettings->service_charge_type}', '$consumer_tax', '$type', '$this->date', '$this->time')";

            return $db->query($stmt);
        } catch (Throwable $th) {
            exit(json_encode($th->getMessage()));
        }
    }

    public static function get($startDate, $endDate, $userId = null)
    {
        global $db;

        try {
            $query = "SELECT vsc.*, u.username AS username 
                      FROM `" . static::$table_name . "` vsc
                      JOIN `users` u ON vsc.user_id = u.id
                      WHERE vsc.date BETWEEN '$startDate' AND '$endDate'";  

            if (!is_null($userId)) {
                $query .= " AND vsc.user_id = '$userId'";
            }

            $result = $db->query($query);

            $data = [];
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }

            return $data;
        } catch (Throwable $th) {
            exit(json_encode($th->getMessage()));
        }
    }

    public static function findByTrackingNumber($trackingNumber, $type = 'successful', $startDate = null, $endDate = null, $userId = null)
    {
        global $db;
        try {
            $query = "SELECT vat, service_charge, consumer_tax 
                      FROM `" . static::$table_name . "` vsc
                      WHERE tracking_no = '$trackingNumber' AND type = '$type'";
    
            if (!is_null($userId)) {
                $query .= " AND user_id = '$userId'";
            }
    
            if (!is_null($startDate) && !is_null($endDate)) {
                $query .= " AND date BETWEEN '$startDate' AND '$endDate'";
            }
    
            $result = $db->query($query);
    
            $totalVat = $totalServiceCharge = $totalConsumerTax = 0;
    
            while ($row = $result->fetch_assoc()) {
                $totalVat += (float) $row['vat'];
                $totalServiceCharge += (float) $row['service_charge'];
                $totalConsumerTax += (float) $row['consumer_tax'];
            }
    
            return [
                'vat' => $totalVat,
                'service_charge' => $totalServiceCharge,
                'consumer_tax' => $totalConsumerTax,
                'total_sum' => $totalVat + $totalServiceCharge + $totalConsumerTax,
            ];
        } catch (Throwable $th) {
            exit(json_encode($th->getMessage()));
        }
    }
    
}
