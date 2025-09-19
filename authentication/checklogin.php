<?php
session_start();
include("../connection/connection.php");

$myusername = $_POST['username'];
$mypassword = $_POST['pwd'];
$myusername =  stripslashes($_POST['username']);
$myusername = strip_tags($myusername);
$myusername = trim($myusername);
$myusername = html_entity_decode($myusername);
$myusername = preg_replace('/[^A-Za-z0-9]/', ' ', $myusername);
$mypassword =  stripslashes($_POST['pwd']);
$mypassword = strip_tags($mypassword);
$mypassword = trim($mypassword);
$mypassword = html_entity_decode($mypassword);
$mypassword = preg_replace('/[^A-Za-z0-9]/', ' ', $mypassword);
$myusername = mysqli_real_escape_string($con, $myusername);
$mypassword = mysqli_real_escape_string($con, $mypassword);

if ($myusername == "" && $mypassword == "") {
	echo "INVALID INPUT";
} else {
	$sql_user = "SELECT * FROM user WHERE binary username='$myusername' and binary password='$mypassword'";
	$result = mysqli_query($con, $sql_user);
	$count = mysqli_num_rows($result);

	if ($count == 1) {
		$row = mysqli_fetch_assoc($result);
		$_SESSION['id'] = $row['user_id'];
		$_SESSION['username'] = $row['username'];
		$_SESSION['department'] = $row['department'];
		$_SESSION['role'] = $row['role_id'];
		echo 1;
	} else {
		echo 'wrong username or passsword!';
	}
}
