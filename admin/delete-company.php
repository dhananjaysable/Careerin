<?php

session_start();

if(empty($_SESSION['id_admin'])) {
	header("Location: index.php");
	exit();
}


require_once("../db.php");

if(isset($_GET['id'])) {

	// Security: Use prepared statements to prevent SQL injection
	$stmt = $conn->prepare("DELETE FROM company WHERE id_company=?");
	$stmt->bind_param("i", $_GET['id']);

	if($stmt->execute()) {
		$stmt->close();
		header("Location: companies.php");
		exit();
	} else {
		$stmt->close();
		// Fail securely without exposing database internals
		echo "Error processing request.";
	}
}