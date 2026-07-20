<?php

session_start();

require_once ("db.php");

$limit = 4;

if (isset($_GET["page"])) {
  $page = $_GET['page'];
} else {
  $page = 1;
}

$start_from = ($page - 1) * $limit;

// ⚡ Bolt: Replace N+1 query with INNER JOIN to improve performance.
// Expected Impact: Reduces database queries from O(N) to O(1) per page load.
$sql = "SELECT job_post.*, company.companyname, company.city, company.logo
        FROM job_post
        INNER JOIN company ON job_post.id_company = company.id_company
        LIMIT $start_from, $limit";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $row1 = array(
      'companyname' => $row['companyname'],
      'city' => $row['city'],
      'logo' => $row['logo']
    );
        ?>

<div class="rounded-xl bg-[#F1F9F9] ">
    <div
        class="attachment-block clearfix hover:cursor-pointer bg-[#DEEDF0] border-[0.2px] border-[#B7D3DF] p-5 h-36 rounded-2xl hover:shadow">
        <img class="attachment-img pb-16 rounded-full" src="uploads/logo/<?php echo $row1['logo']; ?>"
            alt="Attachment Image">
        <div class="attachment-pushed">
            <h4 class="attachment-heading text-2xl"><a href="view-job-post.php?id=<?php echo $row['id_jobpost']; ?>">
                    <?php echo $row['jobtitle']; ?>
                </a> <span class="attachment-heading pull-right">
                    <?php echo $row['maximumsalary']; ?> Rs. /Month
                </span></h4>
            <div class="attachment-text">
                <div><strong>
                        <?php echo $row1['companyname']; ?> |
                        <?php echo $row1['city']; ?> | Experience
                        <?php echo $row['experience']; ?> Years
                    </strong></div>
            </div>
        </div>
    </div>
</div>

<?php
  }
}

$conn->close();