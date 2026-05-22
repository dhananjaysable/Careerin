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
if(isset($_GET['id'])) {

	// Use prepared statement to prevent SQL injection
	$stmt = $conn->prepare("SELECT id_jobpost, id_company FROM job_post WHERE id_jobpost=?");
	$stmt->bind_param("i", $_GET['id']);
	$stmt->execute();
	$result = $stmt->get_result();

	if($result->num_rows > 0) {
		$row = $result->fetch_assoc();
		$id_jobpost = $row['id_jobpost'];
		$id_company = $row['id_company'];
		$stmt->close();

		//Check if user has applied to job post or not.
		$stmt1 = $conn->prepare("SELECT id_apply FROM apply_job_post WHERE id_user=? AND id_jobpost=?");
		$stmt1->bind_param("ii", $_SESSION['id_user'], $id_jobpost);
		$stmt1->execute();
		$result1 = $stmt1->get_result();

		if($result1->num_rows == 0) {
			$stmt1->close();

			// Insert user application securely
			$stmt2 = $conn->prepare("INSERT INTO apply_job_post(id_jobpost, id_company, id_user) VALUES (?, ?, ?)");
			$stmt2->bind_param("iii", $id_jobpost, $id_company, $_SESSION['id_user']);

			if($stmt2->execute() === TRUE) {
				$_SESSION['jobApplySuccess'] = true;
				$stmt2->close();
				$conn->close();
				header("Location: user/index.php");
				exit();
			} else {
				// Avoid exposing database errors to the user for security
				echo "Error: Unable to apply to job post at this time.";
			}
			$stmt2->close();
			$conn->close();

		} else {
			$stmt1->close();
			header("Location: jobs.php");
			exit();
		}
	} else {
		$stmt->close();
		header("Location: jobs.php");
		exit();
	}

} else {
	header("Location: jobs.php");
	exit();
}