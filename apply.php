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

	// 🛡️ Sentinel: Fix SQL Injection by using prepared statements and proper validation
	$id_jobpost = intval($_GET['id']);
	$id_user = intval($_SESSION['id_user']);

	$stmt = $conn->prepare("SELECT id_company, id_jobpost FROM job_post WHERE id_jobpost=?");
	$stmt->bind_param("i", $id_jobpost);
	$stmt->execute();
	$result = $stmt->get_result();

	if($result && $result->num_rows > 0)
	{
		$row = $result->fetch_assoc();
		$id_company = intval($row['id_company']);
		$id_jobpost_actual = intval($row['id_jobpost']);

		//Check if user has applied to job post or not. If not then add his details to apply_job_post table.
		$stmt1 = $conn->prepare("SELECT * FROM apply_job_post WHERE id_user=? AND id_jobpost=?");
		$stmt1->bind_param("ii", $id_user, $id_jobpost_actual);
		$stmt1->execute();
		$result1 = $stmt1->get_result();

		if($result1 && $result1->num_rows == 0) {

			$stmt2 = $conn->prepare("INSERT INTO apply_job_post(id_jobpost, id_company, id_user) VALUES (?, ?, ?)");
			$stmt2->bind_param("iii", $id_jobpost_actual, $id_company, $id_user);

			if($stmt2->execute() === TRUE) {
				$_SESSION['jobApplySuccess'] = true;
				header("Location: user/index.php");
				exit();
			} else {
				// 🛡️ Sentinel: Removed SQL query from error message to prevent info leakage
				echo "An error occurred while applying for the job.";
			}

			$stmt2->close();
		} else {
			header("Location: jobs.php");
			exit();
		}
		$stmt1->close();
	} else {
		header("Location: jobs.php");
		exit();
	}
	$stmt->close();
	$conn->close();

} else {
	header("Location: jobs.php");
	exit();
}