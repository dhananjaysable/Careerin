<?php
require_once("db.php");

$start = microtime(true);
for ($i = 0; $i < 100; $i++) {
    $limit = 4;
    $start_from = 0;

    // N+1 Version (Current)
    $sql = "SELECT * FROM job_post LIMIT $start_from, $limit";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
        $sql1 = "SELECT * FROM company WHERE id_company='{$row['id_company']}'";
        $result1 = $conn->query($sql1);
        if ($result1->num_rows > 0) {
          while ($row1 = $result1->fetch_assoc()) {
            // Do nothing
          }
        }
      }
    }
}
$nplus1_time = microtime(true) - $start;

$start = microtime(true);
for ($i = 0; $i < 100; $i++) {
    $limit = 4;
    $start_from = 0;

    // JOIN Version
    $sql = "SELECT job_post.*, company.companyname, company.city, company.logo FROM job_post INNER JOIN company ON job_post.id_company = company.id_company LIMIT $start_from, $limit";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
        $row1 = $row;
        // Do nothing
      }
    }
}
$join_time = microtime(true) - $start;

echo "N+1 Time: " . round($nplus1_time * 1000, 2) . "ms\n";
echo "JOIN Time: " . round($join_time * 1000, 2) . "ms\n";
echo "Improvement: " . round((($nplus1_time - $join_time) / $nplus1_time) * 100, 2) . "%\n";
