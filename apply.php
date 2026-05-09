<?php

//To Handle Session Variables on This Page
session_start();

if(empty($_SESSION['id_user'])) {
	header("Location: index.php");
	exit();
}

//Including Database Connection From db.php file to avoid rewriting in all files
require_once("db.php");

//If user Actually clicked apply button
if(isset($_GET) && isset($_GET['id'])) {

	// Sentinel: CRITICAL Fix - Use prepared statements to prevent SQL Injection
	$stmt = $conn->prepare("SELECT * FROM job_post WHERE id_jobpost=?");
	$stmt->bind_param("i", $_GET['id']);
	$stmt->execute();
	$result = $stmt->get_result();

	if($result->num_rows > 0)
	{
		$row = $result->fetch_assoc();
		$id_company = $row['id_company'];
	} else {
		header("Location: jobs.php");
		exit();
	}
	$stmt->close();

	//Check if user has applied to job post or not. If not then add his details to apply_job_post table.
	// Sentinel: CRITICAL Fix - Use prepared statements
	$stmt1 = $conn->prepare("SELECT * FROM apply_job_post WHERE id_user=? AND id_jobpost=?");
	$stmt1->bind_param("ii", $_SESSION['id_user'], $row['id_jobpost']);
	$stmt1->execute();
	$result1 = $stmt1->get_result();

    if($result1->num_rows == 0) {  
    	
		// Sentinel: CRITICAL Fix - Use prepared statements
	$stmt_insert = $conn->prepare("INSERT INTO apply_job_post(id_jobpost, id_company, id_user) VALUES (?, ?, ?)");
		$stmt_insert->bind_param("iii", $_GET['id'], $id_company, $_SESSION['id_user']);

		if($stmt_insert->execute() === TRUE) {
			$_SESSION['jobApplySuccess'] = true;
			header("Location: user/index.php");
			exit();
		} else {
			// Sentinel: CRITICAL Fix - Do not leak database errors to the user
			echo "An error occurred while processing your application.";
		}

		$stmt_insert->close();
		$conn->close();

    }  else {
		header("Location: jobs.php");
		exit();
	}

} else {
	header("Location: jobs.php");
	exit();
}