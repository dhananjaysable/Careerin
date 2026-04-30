<?php

session_start();

if(empty($_SESSION['id_admin'])) {
  header("Location: index.php");
  exit();
}

require_once("../db.php");

// SECURITY FIX: explicitly check for 'id' to prevent logical bypasses and undefined index notices
if(isset($_GET['id'])) {

	// SECURITY FIX: Use prepared statement to prevent SQL injection
	$stmt = $conn->prepare("DELETE FROM job_post WHERE id_jobpost=?");
	$stmt->bind_param("i", $_GET['id']);

	if($stmt->execute()) {
		// SECURITY FIX: Use prepared statement to prevent SQL injection
		$stmt1 = $conn->prepare("DELETE FROM apply_job_post WHERE id_jobpost=?");
		$stmt1->bind_param("i", $_GET['id']);
		if($stmt1->execute()) {
		}
		header("Location: active-jobs.php");
		exit();
	} else {
		echo "Error";
	}
}