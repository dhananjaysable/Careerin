<?php
require_once("db.php");
$_GET['page'] = 1;

ob_start();
include('jobpagination.php');
$output = ob_get_clean();

echo "Queries executed:\n";
global $conn;
print_r($conn->queries);
echo "\nOutput length: " . strlen($output) . "\n";
if (count($conn->queries) === 1) {
    echo "Optimization verified: Only 1 query executed.\n";
} else {
    echo "Optimization failed: Multiple queries executed.\n";
}
