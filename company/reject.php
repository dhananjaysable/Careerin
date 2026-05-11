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

// Security enhancement: use prepared statements to prevent SQL injection
$stmt = $conn->prepare("SELECT * FROM apply_job_post WHERE id_company=? AND id_user=? AND id_jobpost=?");
$stmt->bind_param("iii", $_SESSION['id_company'], $_GET['id'], $_GET['id_jobpost']);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0) 
{
  header("Location: index.php");
  exit();
}


$stmt = $conn->prepare("UPDATE apply_job_post SET status='1' WHERE id_company=? AND id_user=? AND id_jobpost=?");
$stmt->bind_param("iii", $_SESSION['id_company'], $_GET['id'], $_GET['id_jobpost']);
if($stmt->execute() === TRUE) {
	header("Location: job-applications.php");
	exit();
}

?>