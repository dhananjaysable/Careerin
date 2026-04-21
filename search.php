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


if (isset($_GET['filter']) && $_GET['filter'] == 'city') {

  // ⚡ Bolt: Resolved N+1 query problem by using JOIN instead of querying company details and job posts in a loop
  $sql = "SELECT job_post.*, company.companyname, company.city, company.logo FROM job_post INNER JOIN company ON job_post.id_company=company.id_company WHERE company.city='$_GET[search]' LIMIT $start_from, $limit";

  $result = $conn->query($sql);
  if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
      ?>

<div class="attachment-block clearfix">
    <img class="attachment-img" src="uploads/logo/<?php echo $row['logo']; ?>" alt="Attachment Image">
    <div class="attachment-pushed">
        <h4 class="attachment-heading"><a
                href="view-job-post.php?id=<?php echo $row['id_jobpost']; ?>"><?php echo $row['jobtitle']; ?></a> <span
                class="attachment-heading pull-right">Rs<?php echo $row['maximumsalary']; ?>/Month</span></h4>
        <div class="attachment-text">
            <div><strong><?php echo $row['companyname']; ?> | <?php echo $row['city']; ?> | Experience
                    <?php echo $row['experience']; ?> Years</strong></div>
        </div>
    </div>
</div>

<?php
    }
  }


} else {

  if (isset($_GET['filter']) && $_GET['filter'] == 'searchBar') {

    $search = $_GET['search'];
    // ⚡ Bolt: Resolved N+1 query problem by using JOIN instead of querying company details in a loop
    $sql = "SELECT job_post.*, company.companyname, company.city, company.logo FROM job_post INNER JOIN company ON job_post.id_company=company.id_company WHERE jobtitle LIKE '%$search%' LIMIT $start_from, $limit";

  } else if (isset($_GET['filter']) && $_GET['filter'] == 'experience') {

    // ⚡ Bolt: Resolved N+1 query problem by using JOIN instead of querying company details in a loop
    $sql = "SELECT job_post.*, company.companyname, company.city, company.logo FROM job_post INNER JOIN company ON job_post.id_company=company.id_company WHERE experience>='$_GET[search]' LIMIT $start_from, $limit";

  }

  $result = $conn->query($sql);
  if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
      ?>

<div class="attachment-block clearfix">
    <img class="attachment-img" src="uploads/logo/<?php echo $row['logo']; ?>" alt="Attachment Image">
    <div class="attachment-pushed">
        <h4 class="attachment-heading"><a
                href="view-job-post.php?id=<?php echo $row['id_jobpost']; ?>"><?php echo $row['jobtitle']; ?></a> <span
                class="attachment-heading pull-right">$<?php echo $row['maximumsalary']; ?>/Month</span></h4>
        <div class="attachment-text">
            <div><strong><?php echo $row['companyname']; ?> | <?php echo $row['city']; ?> | Experience
                    <?php echo $row['experience']; ?> Years</strong></div>
        </div>
    </div>
</div>

<?php
    }
  }

}




$conn->close();