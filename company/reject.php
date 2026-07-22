<?php

//To Handle Session Variables on This Page
session_start();

//If user Not logged in then redirect them back to homepage. 
//This is required if user tries to manually enter view-job-post.php in URL.
if(empty($_SESSION['id_company'])) {
  header("Location: ../index.php");
  exit();
}

//Including Database Connection From db.php file to avoid rewriting in all files  
require_once("../db.php");

$company_id = (int) $_SESSION['id_company'];
$user_id = (int) $_GET['id'];
$jobpost_id = (int) $_GET['id_jobpost'];

$sql = "SELECT * FROM apply_job_post WHERE id_company='$company_id' AND id_user='$user_id' AND id_jobpost='$jobpost_id'";
$result = $conn->query($sql);
if($result->num_rows == 0) 
{
  header("Location: index.php");
  exit();
}


$sql = "UPDATE apply_job_post SET status='1' WHERE id_company='$company_id' AND id_user='$user_id' AND id_jobpost='$jobpost_id'";
if($conn->query($sql) === TRUE) {
	header("Location: job-applications.php");
	exit();
}

?>