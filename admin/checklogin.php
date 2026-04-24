<?php

//To Handle Session Variables on This Page
session_start();

//Including Database Connection From db.php file to avoid rewriting in all files
require_once("../db.php");

//If user Actually clicked login button 
if(isset($_POST)) {

	$username = $_POST['username'];
	$password = $_POST['password'];

	//sql query to check user login using prepared statement
	$stmt = $conn->prepare("SELECT * FROM admin WHERE username=?");
	$stmt->bind_param("s", $username);
	$stmt->execute();
	$result = $stmt->get_result();

	//if admin table has this this login details
	if($result->num_rows > 0) {
		//output data
		while($row = $result->fetch_assoc()) {
			$hash = $row['password'];
			
			$password_match = false;
			if (password_verify($password, $hash)) {
				$password_match = true;
			} else if ($password === $hash) {
				// Fallback for plain text password
				$password_match = true;
				// Upgrade password to hash
				$new_hash = password_hash($password, PASSWORD_DEFAULT);
				$update_stmt = $conn->prepare("UPDATE admin SET password=? WHERE id_admin=?");
				$update_stmt->bind_param("si", $new_hash, $row['id_admin']);
				$update_stmt->execute();
				$update_stmt->close();
			}

			if ($password_match) {
				//Set some session variables for easy reference
				$_SESSION['id_admin'] = $row['id_admin'];
				header("Location: dashboard.php");
				exit();
			}
		}
 	}

	$_SESSION['loginError'] = true;
	header("Location: index.php");
	exit();

 	$conn->close();

} else {
	header("Location: index.php");
	exit();
}