<?php
require_once("db.php");

$start = microtime(true);
for ($i = 0; $i < 100; $i++) {
    $sql = "SELECT * FROM job_post LIMIT 0, 4";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $sql1 = "SELECT * FROM company WHERE id_company='" . $row['id_company'] . "'";
            $result1 = $conn->query($sql1);
            if ($result1 && $result1->num_rows > 0) {
                while ($row1 = $result1->fetch_assoc()) {
                    $x = $row1['companyname'];
                }
            }
        }
    }
}
$end = microtime(true);
echo "N+1 Time: " . ($end - $start) . "\n";

$start = microtime(true);
for ($i = 0; $i < 100; $i++) {
    $sql = "SELECT job_post.*, company.companyname, company.logo, company.city FROM job_post INNER JOIN company ON job_post.id_company=company.id_company LIMIT 0, 4";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $row1 = $row;
            $x = $row1['companyname'];
        }
    }
}
$end = microtime(true);
echo "INNER JOIN Time: " . ($end - $start) . "\n";
