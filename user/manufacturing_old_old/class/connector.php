<?php
include("../../connection/connection.php");
if(isset($_SESSION['username'])&&$_SESSION['department']=="mfg"){

try {
    $con = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo 'Connection failed: ' . $e->getMessage();
}

}