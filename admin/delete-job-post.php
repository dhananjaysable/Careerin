<?php

session_start();

if(empty($_SESSION['id_admin'])) {
  header("Location: index.php");
  exit();
}

require_once("../db.php");

if(isset($_GET['id'])) {

	// 🛡️ Sentinel: Fixed SQL Injection vulnerability using prepared statements
	$stmt = $conn->prepare("DELETE FROM job_post WHERE id_jobpost=?");
	$stmt->bind_param("i", $_GET['id']);
	if($stmt->execute()) {
		$stmt->close();
		$stmt1 = $conn->prepare("DELETE FROM apply_job_post WHERE id_jobpost=?");
		$stmt1->bind_param("i", $_GET['id']);
		if($stmt1->execute()) {
			$stmt1->close();
		}
		header("Location: active-jobs.php");
		exit();
	} else {
		echo "Error";
	}
}