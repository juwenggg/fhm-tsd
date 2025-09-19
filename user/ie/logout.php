<?php
session_start();
session_destroy();
unset($_SESSION["id"]);
unset($_SESSION["username"]);
unset($_SESSION["usertype"]);
unset($_SESSION['so_number']);
unset($_SESSION['so_num']);
header("location: ../index.php?msg=You%20have%20been%20logged%20out!&type=information");
?>