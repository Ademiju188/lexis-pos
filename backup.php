<?php
// Define source files to copy
$filesToCopy = [
    'inventory/store/new.php',
    'config/index.php',
    'private/classes/Site.class.php',
    'w/receipt.php',
    'private/classes/VATServiceCharge.class.php',
    'private/classes/HappyHourNotifier.class.php',
    'w/check.php',
    'cashier/bill/print.php',
    'w/print_docket3.php',
    'report/sales_analysis/report.php',
    'report/sales_analysis/print.php',
    'report/vat-service-charge/report.php',
    'w/bill.php',
    'private/classes/TransactionHandler.class.php',
    'w/debt.php',
    'w/debt_receipt.php',
    'w/complementary.php',
    'w/comp_receipt.php',
    'w/add.php',
    'private/classes/TempTransaction.class.php',
    'w/menu.php',
    'w/sent.php',
    'w/batch_update.php',
    'w/confirm.php',
    'w/update.php',
    'inventory/store/branch-transfer.php',
    'private/classes/Department.class.php',
    'inventory/store/adjust.php',
    'inventory/store/edit.php',
    'inventory/store/formFields.php',
    'report/debtor/report.php',
    'report/complementary/report.php',
    'w/update_price.php',
    'private/classes/TempTransaction.class.php',
    'w/batch_update.php',
    'w/receipt.php',
    'w/bill.php',
    'w/debt_receipt.php',
    'w/comp_receipt.php',
    'private/classes/Site.class.php',
    'private/shared/general_sidebar.php',
];

// Define backup directory (change this to your desired location)
$backupDir = 'backup_updates';

// Create backup directory if it doesn't exist
if (!file_exists($backupDir)) {
    mkdir($backupDir, 0755, true);
}

// Initialize counters
$successCount = 0;
$failCount = 0;

echo "Starting file copy process..." . '<br />';

foreach ($filesToCopy as $filePath) {
    // Check if source file exists
    if (file_exists($filePath)) {
        // Create directory structure in backup location
        $dirPath = dirname($filePath);
        $backupPath = $backupDir . '/' . $dirPath;
        
        if (!file_exists($backupPath)) {
            mkdir($backupPath, 0755, true);
        }
        
        // Copy the file
        $destination = $backupDir . '/' . $filePath;
        
        if (copy($filePath, $destination)) {
            echo "Successfully copied: $filePath\n" . '<br />';
            $successCount++;
        } else {
            echo "Failed to copy: $filePath\n" . '<br />';
            $failCount++;
        }
    } else {
        echo "File not found: $filePath\n";
        $failCount++;
    }
}

echo "\nCopy process completed.\n" . '<br />';
echo "Successfully copied: $successCount files\n" . '<br />';
echo "Failed to copy: $failCount files\n" . '<br />';

// If running in a browser, add line breaks
if (php_sapi_name() !== 'cli') {
    echo nl2br("\n");
}
?>