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

// ⚡ Bolt Performance Optimization:
// Replaced N+1 query pattern with a single INNER JOIN.
// Previously, it executed 1 query for jobs + N queries for company details per page.
// Now it executes exactly 1 query total, significantly reducing DB roundtrips.
$sql = "SELECT job_post.*, company.logo, company.companyname, company.city FROM job_post INNER JOIN company ON job_post.id_company=company.id_company LIMIT $start_from, $limit";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
        ?>

<div class="rounded-xl bg-[#F1F9F9] ">
    <div
        class="attachment-block clearfix hover:cursor-pointer bg-[#DEEDF0] border-[0.2px] border-[#B7D3DF] p-5 h-36 rounded-2xl hover:shadow">
        <img class="attachment-img pb-16 rounded-full" src="uploads/logo/<?php echo $row['logo']; ?>"
            alt="Attachment Image">
        <div class="attachment-pushed">
            <h4 class="attachment-heading text-2xl"><a href="view-job-post.php?id=<?php echo $row['id_jobpost']; ?>">
                    <?php echo $row['jobtitle']; ?>
                </a> <span class="attachment-heading pull-right">
                    <?php echo $row['maximumsalary']; ?> Rs. /Month
                </span></h4>
            <div class="attachment-text">
                <div><strong>
                        <?php echo $row['companyname']; ?> |
                        <?php echo $row['city']; ?> | Experience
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