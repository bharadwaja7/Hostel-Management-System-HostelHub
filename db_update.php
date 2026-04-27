<?php
include('includes/config.php');

$queries = [
    "ALTER TABLE registration ADD COLUMN transaction_id VARCHAR(255) NULL AFTER updationDate",
    "ALTER TABLE registration ADD COLUMN payment_screenshot VARCHAR(255) NULL AFTER transaction_id"
];

foreach ($queries as $q) {
    if ($mysqli->query($q)) {
        echo "Successfully executed: $q\n";
    } else {
        echo "Error or already exists: " . $mysqli->error . "\n";
    }
}
?>
