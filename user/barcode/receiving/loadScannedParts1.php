<?php
  session_start();
  include("../../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="receiving"){
	  include("include/cookie.php");
      $filename = "Received barcode.xls"; // File Name
    // Download file
    header("Content-Disposition: attachment; filename=\"$filename\"");
    header("Content-Type: application/vnd.ms-excel");
    $sql5 = "SELECT r.barcode,r.receive_date FROM receiving r
    LEFT JOIN so_number s ON r.so_number = s.`so_number`
    WHERE r.receive_date IS NOT NULL 
    AND r.receive_date > CURDATE()  
    AND s.`status` = 'pending'
    ORDER BY r.receive_date DESC";
    $result5 = mysqli_query($con,$sql5);
    $countItemParts = mysqli_num_rows($result5);
    if($countItemParts!=0){
          // Write data to file
        $flag = false;
          while($row = mysqli_fetch_assoc($result5)){
              if (!$flag) {
                echo implode("\t", array_keys($row)) . "\r\n";
                $flag = true;
              }
              echo implode("\t", array_values($row)) . "\r\n";
          }
        }
                      
    }
  ?>