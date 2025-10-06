<?php
// Configuration
$host = 'localhost'; // Database host
$username = 'root'; // Database username
$password = ''; // Database password
$database = 'openbar'; // Database name
$backupDir =  __DIR__ . '/'; // Directory to store backups
$backupFilename = 'backup.sql'; // Backup filename

// Command to run mysqldump
$command = "C:\\xampp\\mysql\\bin\\mysqldump.exe --host={$host} --user={$username} --password={$password} {$database} > {$backupDir}{$backupFilename}";
    
// Execute command
exec($command, $output, $returnValue);

// Check if backup was successful
if ($returnValue === 0) {
    echo "Database backup successful.\n";
} else {
    echo "Database backup failed.\n";
    echo "Error: " . implode("\n", $output) . "\n";
}

?>