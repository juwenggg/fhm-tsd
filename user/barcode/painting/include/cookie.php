<?php
	  $name = $_SESSION['username'];
	  $value = $_SESSION['department'];
	  setcookie($name,$value,0);

?>