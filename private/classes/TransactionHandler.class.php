<?php
class TransactionHandler
{
    private $conn;
    private $transaction;
    private $waiterId;
    private $waiterUsername;
    private $date_only;
    private $time_only;
    private $sum_transactions;
    private $total_temp_transaction;
    private $total_change;

    public function __construct($transaction, $waiterId, $waiterUsername, $date_only, $time_only, $sum_transactions, $total_temp_transaction, $total_change)
    {
        global $db;
        $this->conn = $db;
        $this->transaction = $transaction;
        $this->waiterId = $waiterId;
        $this->waiterUsername = $waiterUsername;
        $this->date_only = $date_only;
        $this->time_only = $time_only;
        $this->sum_transactions = $sum_transactions;
        $this->total_temp_transaction = $total_temp_transaction;
        $this->total_change = $total_change;
    }

    public function processTransaction()
    {
        $conn = $this->conn;

        // Start transaction (MySQLi way)
        $conn->autocommit(false);
        $success = true;

        try {
            // Process payment methods
            if (!$this->processPaymentMethod('cash')) {
                throw new Exception("Failed to process cash payment");
            }
            if (!$this->processPaymentMethod('pos')) {
                throw new Exception("Failed to process POS payment");
            }
            if (!$this->processPaymentMethod('transfer')) {
                throw new Exception("Failed to process transfer payment");
            }

            // Process transactions
            if (
                !$this->moveFromTempToMain('transactions', 'transactions', [
                    'product_id',
                    'qty_sold',
                    'total_amount',
                    'sold_by',
                    'tracking_no',
                    'table_no',
                    'seen',
                    'served',
                    'sent',
                    'date_only',
                    'time_only',
                    'profit'
                ])
            ) {
                throw new Exception("Failed to move transactions");
            }

            // Create receipt
            if (!$this->createReceipt()) {
                throw new Exception("Failed to create receipt");
            }

            // Record received cash
            if (!$this->recordReceivedCash()) {
                throw new Exception("Failed to record received cash");
            }

            // Update customer table
            if (!$this->updateCustomerTable()) {
                throw new Exception("Failed to update customer table");
            }

            // Clean up temp tables
            if (!$this->cleanupTempTables()) {
                throw new Exception("Failed to cleanup temp tables");
            }

            // Commit the transaction
            $conn->commit();
        } catch (Exception $e) {
            $conn->rollback();
            error_log("Transaction failed: " . $e->getMessage());
            
            // FIXED: Force cleanup temp tables even when errors occur
            // This ensures no temp_ records are left behind
            try {
                $this->forceCleanupTempTables();
            } catch (Exception $cleanupError) {
                error_log("Force cleanup also failed: " . $cleanupError->getMessage());
            }
            
            $success = false;
        } finally {
            $conn->autocommit(true); // Restore autocommit mode
        }

        return $success;
    }

    private function processPaymentMethod($method)
    {
        $tempTable = "temp_$method";
        $mainTable = $method;
        $tracking_no = Mike::e($this->transaction->tracking_no);

        // Check if record exists in temp table
        if (!$this->recordExists($tempTable, $tracking_no)) {
            return true; // Nothing to process
        }

        // Insert into main table
        $columns = $method === 'cash'
            ? 'amount, tracking_no, date_only, time_only, user_id, change_remaining'
            : 'amount, tracking_no, date_only, time_only, user_id';

        $values = $method === 'cash'
            ? "amount, tracking_no, date_only, time_only, user_id, " . $this->conn->real_escape_string($this->total_change)
            : "amount, tracking_no, date_only, time_only, user_id";

        $sql = "INSERT INTO $mainTable ($columns) 
                SELECT $values FROM $tempTable 
                WHERE tracking_no = '" . $this->conn->real_escape_string($tracking_no) . "'";

        if (!$this->conn->query($sql)) {
            throw new Exception("Failed to insert into $mainTable: " . $this->conn->error);
        }

        // Update user_id in main table
        $updateSql = "UPDATE $mainTable SET user_id = '" . $this->conn->real_escape_string($this->waiterId) . "' 
                      WHERE tracking_no = '" . $this->conn->real_escape_string($tracking_no) . "'";

        if (!$this->conn->query($updateSql)) {
            throw new Exception("Failed to update $mainTable: " . $this->conn->error);
        }

        return true;
    }

    private function moveFromTempToMain($tempTable, $mainTable, $columns)
    {
        $tracking_no = Mike::e($this->transaction->tracking_no);

        if (!$this->recordExists("temp_$tempTable", $tracking_no)) {
            return true; // Nothing to process
        }

        $columnList = implode(', ', $columns);
        $sql = "INSERT INTO $mainTable ($columnList) 
                SELECT $columnList FROM temp_$tempTable 
                WHERE tracking_no = '" . $this->conn->real_escape_string($tracking_no) . "'";

        if (!$this->conn->query($sql)) {
            throw new Exception("Failed to move from temp_$tempTable to $mainTable: " . $this->conn->error);
        }

        return true;
    }

    private function createReceipt()
    {
        $sql = "INSERT INTO receipt (tracking_code, date_only, time_only, total_amount, amount_paid, user_id) 
                VALUES (
                    '" . $this->conn->real_escape_string(Mike::e($this->transaction->tracking_no)) . "', 
                    '" . $this->conn->real_escape_string(Mike::e($this->date_only)) . "', 
                    '" . $this->conn->real_escape_string(Mike::e($this->time_only)) . "', 
                    '" . $this->conn->real_escape_string(Mike::e($this->sum_transactions)) . "', 
                    '" . $this->conn->real_escape_string(Mike::e($this->total_temp_transaction)) . "', 
                    '" . $this->conn->real_escape_string(Mike::e($this->waiterId)) . "'
                )";

        if (!$this->conn->query($sql)) {
            throw new Exception("Failed to create receipt: " . $this->conn->error);
        }

        return true;
    }

    private function recordReceivedCash()
    {
        $sql = "INSERT INTO received_cash (user_id, table_no, tracking_no, amount, date_only, time_only) 
                VALUES (
                    '" . $this->conn->real_escape_string(Mike::e($this->waiterId)) . "', 
                    '" . $this->conn->real_escape_string(Mike::e($this->transaction->table_no)) . "', 
                    '" . $this->conn->real_escape_string(Mike::e($this->transaction->tracking_no)) . "', 
                    '" . $this->conn->real_escape_string(Mike::e($this->sum_transactions)) . "', 
                    '" . $this->conn->real_escape_string(Mike::e($this->date_only)) . "', 
                    '" . $this->conn->real_escape_string(Mike::e($this->time_only)) . "'
                )";

        if (!$this->conn->query($sql)) {
            throw new Exception("Failed to record received cash: " . $this->conn->error);
        }

        return true;
    }

    private function updateCustomerTable()
    {
        $newTrackingNo = Mike::e(strtolower($this->waiterUsername)) . "_" . Mike::random_number();
        $sql = "UPDATE customers_table 
                SET in_use = '0', 
                    tracking_no = '" . $this->conn->real_escape_string($newTrackingNo) . "' 
                WHERE tracking_no = '" . $this->conn->real_escape_string(Mike::e($this->transaction->tracking_no)) . "'";

        if (!$this->conn->query($sql)) {
            throw new Exception("Failed to update customer table: " . $this->conn->error);
        }

        return true;
    }

    private function cleanupTempTables()
    {
        $tables = ['transactions', 'cash', 'pos', 'transfer', 'bill'];
        $tracking_no = Mike::e($this->transaction->tracking_no);
        $errors = [];

        foreach ($tables as $table) {
            $tempTable = "temp_$table";
            if ($table === 'bill') {
                $tempTable = 'bill';
                $whereColumn = 'tracking_code';
            } else {
                $whereColumn = 'tracking_no';
            }

            // Always attempt to delete, don't check if record exists first
            $sql = "DELETE FROM $tempTable WHERE $whereColumn = '" . $this->conn->real_escape_string($tracking_no) . "'";
            if (!$this->conn->query($sql)) {
                $errors[] = "Failed to delete from $tempTable: " . $this->conn->error;
            }
        }

        // If there were any errors, throw an exception with all error messages
        if (!empty($errors)) {
            throw new Exception("Cleanup errors: " . implode("; ", $errors));
        }

        return true;
    }

    /**
     * Force cleanup method that runs even when errors occur
     * This ensures no temp_ records are left behind
     */
    private function forceCleanupTempTables()
    {
        $tables = ['transactions', 'cash', 'pos', 'transfer', 'bill'];
        $tracking_no = Mike::e($this->transaction->tracking_no);
        $cleanedTables = [];

        foreach ($tables as $table) {
            $tempTable = "temp_$table";
            if ($table === 'bill') {
                $tempTable = 'bill';
                $whereColumn = 'tracking_code';
            } else {
                $whereColumn = 'tracking_no';
            }

            // Force delete without checking for errors
            $sql = "DELETE FROM $tempTable WHERE $whereColumn = '" . $this->conn->real_escape_string($tracking_no) . "'";
            $this->conn->query($sql);
            $cleanedTables[] = $tempTable;
        }

        error_log("Force cleanup completed for tracking_no: $tracking_no. Cleaned tables: " . implode(", ", $cleanedTables));
        return true;
    }

    private function recordExists($table, $tracking_no, $column = 'tracking_no')
    {
        $sql = "SELECT COUNT(*) as count FROM $table WHERE $column = '" . $this->conn->real_escape_string($tracking_no) . "'";
        $result = $this->conn->query($sql);

        if (!$result) {
            throw new Exception("Failed to check record existence in $table: " . $this->conn->error);
        }

        $row = $result->fetch_assoc();
        return $row['count'] > 0;
    }

    public function processDebitTransaction()
    {
        $conn = $this->conn;
        $conn->autocommit(false); // Start transaction
        $success = true;
        $tracking_no = Mike::e($this->transaction->tracking_no);

        try {
            // Process cash payment
            $sql_cash = "INSERT INTO cash(amount, tracking_no, date_only, time_only, user_id, change_remaining)
                        SELECT amount, tracking_no, date_only, time_only, user_id, '0' FROM temp_cash
                        WHERE tracking_no = '$tracking_no'";
            if (!$conn->query($sql_cash)) {
                throw new Exception("Cash processing failed: " . $conn->error);
            }

            // Process POS payment
            $sql_pos = "INSERT INTO pos(amount, tracking_no, date_only, time_only, user_id)
                       SELECT amount, tracking_no, date_only, time_only, user_id FROM temp_pos
                       WHERE tracking_no = '$tracking_no'";
            if (!$conn->query($sql_pos)) {
                throw new Exception("POS processing failed: " . $conn->error);
            }

            // Process transfer payment
            $sql_transfer = "INSERT INTO transfer(amount, tracking_no, date_only, time_only, user_id)
                            SELECT amount, tracking_no, date_only, time_only, user_id FROM temp_transfer
                            WHERE tracking_no = '$tracking_no'";
            if (!$conn->query($sql_transfer)) {
                throw new Exception("Transfer processing failed: " . $conn->error);
            }

            // Process main transactions
            $sql_transaction = "INSERT INTO transactions(product_id, qty_sold, total_amount, sold_by, tracking_no, 
                              table_no, seen, served, sent, date_only, time_only, profit)
                              SELECT product_id, qty_sold, total_amount, sold_by, tracking_no, table_no, 
                              seen, served, sent, date_only, time_only, profit FROM temp_transactions
                              WHERE tracking_no = '$tracking_no'";
            if (!$conn->query($sql_transaction)) {
                throw new Exception("Transaction processing failed: " . $conn->error);
            }

            // Create receipt
            $sql_receipt = "INSERT INTO receipt (tracking_code, date_only, time_only, total_amount, amount_paid, user_id)
                           VALUES(
                               '$tracking_no',
                               '" . Mike::e($this->date_only) . "',
                               '" . Mike::e($this->time_only) . "',
                               '" . Mike::e($this->sum_transactions['total_amount']) . "',
                               '" . Mike::e($this->total_temp_transaction) . "',
                               '" . Mike::e($this->logged_user->id) . "'
                           )";
            if (!$conn->query($sql_receipt)) {
                throw new Exception("Receipt creation failed: " . $conn->error);
            }

            // Record received cash
            $sql_received = "INSERT INTO received_cash (user_id, table_no, tracking_no, amount, date_only, time_only)
                            VALUES(
                                '" . Mike::e($this->logged_user->id) . "',
                                '" . Mike::e($this->transaction->table_no) . "',
                                '$tracking_no',
                                '" . Mike::e($this->sum_transactions['total_amount']) . "',
                                '" . Mike::e($this->date_only) . "',
                                '" . Mike::e($this->time_only) . "'
                            )";
            if (!$conn->query($sql_received)) {
                throw new Exception("Received cash recording failed: " . $conn->error);
            }

            // Update customer table
            $this->updateTrackingNo($tracking_no);

            // Clean up temp tables
            $this->cleanupDebitTempTables($tracking_no);

            $conn->commit();
        } catch (Exception $e) {
            $conn->rollback();
            error_log("Debit transaction failed: " . $e->getMessage());
            $success = false;
        } finally {
            $conn->autocommit(true);
        }

        return $success;
    }

    private function cleanupDebitTempTables($tracking_no)
    {
        $tables = [
            'temp_transactions' => 'tracking_no',
            'bill' => 'tracking_code',
            'temp_cash' => 'tracking_no',
            'temp_pos' => 'tracking_no',
            'temp_transfer' => 'tracking_no'
        ];

        $errors = [];
        $cleanedTables = [];

        foreach ($tables as $table => $column) {
            $sql = "DELETE FROM $table WHERE $column = '" . $this->conn->real_escape_string($tracking_no) . "'";
            if (!$this->conn->query($sql)) {
                $errors[] = "Failed to clean up $table: " . $this->conn->error;
            } else {
                $cleanedTables[] = $table;
            }
        }

        // Log cleanup results
        error_log("Debit cleanup completed for tracking_no: $tracking_no. Cleaned tables: " . implode(", ", $cleanedTables));
        
        // If there were any errors, throw an exception with all error messages
        if (!empty($errors)) {
            throw new Exception("Debit cleanup errors: " . implode("; ", $errors));
        }

        return true;
    }

    /**
     * Public method to force cleanup temp tables for a specific tracking number
     * This can be called externally if needed
     */
    public function forceCleanupForTrackingNo($tracking_no)
    {
        $tables = ['transactions', 'cash', 'pos', 'transfer', 'bill'];
        $cleanedTables = [];
        $errors = [];
        $this->updateTrackingNo($tracking_no);
        foreach ($tables as $table) {
            $tempTable = "temp_$table";
            if ($table === 'bill') {
                $tempTable = 'bill';
                $whereColumn = 'tracking_code';
            } else {
                $whereColumn = 'tracking_no';
            }

            // Force delete without checking for errors
            $sql = "DELETE FROM $tempTable WHERE $whereColumn = '" . $this->conn->real_escape_string($tracking_no) . "'";
            if ($this->conn->query($sql)) {
                $cleanedTables[] = $tempTable;
            } else {
                $errors[] = "Failed to clean $tempTable: " . $this->conn->error;
            }
        }

        error_log("External force cleanup for tracking_no: $tracking_no. Cleaned tables: " . implode(", ", $cleanedTables));
        
        if (!empty($errors)) {
            error_log("External force cleanup errors: " . implode("; ", $errors));
        }

        return [
            'success' => empty($errors),
            'cleaned_tables' => $cleanedTables,
            'errors' => $errors
        ];
    }

    private function updateTrackingNo($tracking_no)
    {
        $newTrackingNo = Mike::e(strtolower($this->waiterUsername)) . "_" . Mike::random_number();
        $sql = "UPDATE customers_table SET in_use = '0', tracking_no = '$newTrackingNo' WHERE tracking_no = '$tracking_no'";
        if (!$this->conn->query($sql)) {
            throw new Exception("Failed to update tracking no: " . $this->conn->error);
        }
    }
}

