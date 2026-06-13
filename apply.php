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
if(isset($_GET)) {

	// [Security] Use prepared statements to prevent SQL Injection
	$stmt = $conn->prepare("SELECT * FROM job_post WHERE id_jobpost=?");
	$stmt->bind_param('i', $_GET['id']);
	$stmt->execute();
	$result = $stmt->get_result();
	if($result && ($row = $result->fetch_assoc()))
	{
	    	$id_company = $row['id_company'];
	}
	$stmt->close();

	//Check if user has applied to job post or not. If not then add his details to apply_job_post table.
	// [Security] Use prepared statements to prevent SQL Injection
	$stmt1 = $conn->prepare("SELECT * FROM apply_job_post WHERE id_user=? AND id_jobpost=?");
	$stmt1->bind_param('ii', $_SESSION['id_user'], $row['id_jobpost']);
	$stmt1->execute();
	$result1 = $stmt1->get_result();
    if($result1 && $result1->num_rows == 0) {
    	
	$stmt2 = $conn->prepare("INSERT INTO apply_job_post(id_jobpost, id_company, id_user) VALUES (?, ?, ?)");
		$stmt2->bind_param('iii', $_GET['id'], $id_company, $_SESSION['id_user']);

		if($stmt2->execute()===TRUE) {
			$_SESSION['jobApplySuccess'] = true;
			header("Location: user/index.php");
			exit();
		} else {
			// [Security] Do not leak database errors to the user
			echo "An error occurred while processing your request.";
		}
		$stmt2->close();

		$conn->close();

    }  else {
		header("Location: jobs.php");
		exit();
	}
	

} else {
	header("Location: jobs.php");
	exit();
}