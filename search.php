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

  $search = $_GET['search'];
  // ⚡ Bolt: Optimized query by replacing N+1 nested queries with a single INNER JOIN
  $sql = "SELECT job_post.*, company.companyname, company.city, company.logo FROM company INNER JOIN job_post ON company.id_company = job_post.id_company WHERE company.city='$search' LIMIT $start_from, $limit";

  $result = $conn->query($sql);
  if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
      $row1 = $row;
      ?>

<div class="attachment-block clearfix">
    <img class="attachment-img" src="uploads/logo/<?php echo $row1['logo']; ?>" alt="Attachment Image">
    <div class="attachment-pushed">
        <h4 class="attachment-heading"><a
                href="view-job-post.php?id=<?php echo $row['id_jobpost']; ?>"><?php echo $row['jobtitle']; ?></a> <span
                class="attachment-heading pull-right">Rs<?php echo $row['maximumsalary']; ?>/Month</span></h4>
        <div class="attachment-text">
            <div><strong><?php echo $row1['companyname']; ?> | <?php echo $row1['city']; ?> | Experience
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
    // ⚡ Bolt: Optimized query by replacing N+1 nested queries with a single INNER JOIN
    $sql = "SELECT job_post.*, company.companyname, company.city, company.logo FROM job_post INNER JOIN company ON job_post.id_company = company.id_company WHERE jobtitle LIKE '%$search%' LIMIT $start_from, $limit";


  } else if (isset($_GET['filter']) && $_GET['filter'] == 'experience') {

    // ⚡ Bolt: Optimized query by replacing N+1 nested queries with a single INNER JOIN
    $sql = "SELECT job_post.*, company.companyname, company.city, company.logo FROM job_post INNER JOIN company ON job_post.id_company = company.id_company WHERE experience>='$_GET[search]' LIMIT $start_from, $limit";

  }

  $result = $conn->query($sql);
  if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
      $row1 = $row;
      ?>

<div class="attachment-block clearfix">
    <img class="attachment-img" src="uploads/logo/<?php echo $row1['logo']; ?>" alt="Attachment Image">
    <div class="attachment-pushed">
        <h4 class="attachment-heading"><a
                href="view-job-post.php?id=<?php echo $row['id_jobpost']; ?>"><?php echo $row['jobtitle']; ?></a> <span
                class="attachment-heading pull-right">$<?php echo $row['maximumsalary']; ?>/Month</span></h4>
        <div class="attachment-text">
            <div><strong><?php echo $row1['companyname']; ?> | <?php echo $row1['city']; ?> | Experience
                    <?php echo $row['experience']; ?> Years</strong></div>
        </div>
    </div>
</div>

<?php
    }
  }

}




$conn->close();