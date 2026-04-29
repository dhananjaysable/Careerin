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

// Check if parameters are provided
if(!isset($_GET['id']) || !isset($_GET['id_jobpost'])) {
  header("Location: index.php");
  exit();
}

$id_company = $_SESSION['id_company'];
$id_user = $_GET['id'];
$id_jobpost = $_GET['id_jobpost'];

$sql = "SELECT * FROM apply_job_post WHERE id_company=? AND id_user=? AND id_jobpost=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iii", $id_company, $id_user, $id_jobpost);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0) 
{
  header("Location: index.php");
  exit();
}
$stmt->close();

$sql = "UPDATE apply_job_post SET status='1' WHERE id_company=? AND id_user=? AND id_jobpost=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iii", $id_company, $id_user, $id_jobpost);
if($stmt->execute()) {
	header("Location: job-applications.php");
	exit();
}
$stmt->close();

?>