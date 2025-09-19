<?php
	session_start();
	include("../../connection/connection.php");

    if (isset($_SESSION['username']) && $_SESSION['department'] == "tsd") {