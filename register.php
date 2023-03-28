<?php
include 'includes/conn.php';
session_start();
if (isset($_SESSION['admin'])) {
	header('location: admin/home.php');
}

if (isset($_SESSION['voter'])) {
	header('location: home.php');
}

if (isset($_POST['register'])) {
	$firstname = $_POST['firstname'];
	$lastname = $_POST['lastname'];
	$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
	$filename = $_FILES['photo']['name'];
	if (!empty($filename)) {
		move_uploaded_file($_FILES['photo']['tmp_name'], 'images/' . $filename);
	}
	//generate voters id
	$set = '123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
	$voter = substr(str_shuffle($set), 0, 15);

	$sql = "INSERT INTO voters (voters_id, password, firstname, lastname, photo) VALUES ('$voter', '$password', '$firstname', '$lastname', '$filename')";
	if ($conn->query($sql)) {
		$_SESSION['success'] = 'Registered successfully';
		if ($row = $conn->query("SELECT * FROM voters WHERE voters_id = '$voter'")->fetch_assoc()){
			$_SESSION['voter'] = $row['id'];
		}
	} else {
		$_SESSION['error'] = $conn->error;
	}
} else {
	$_SESSION['error'] = 'Fill up registeration form first';
}

header('location: index.php');
