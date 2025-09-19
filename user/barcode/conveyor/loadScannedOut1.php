<?php
  session_start();
  include("../../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="conveyor"){
	  include("include/cookie.php");
      $filename = "Scanned out barcode.xls"; // File Name
    // Download file
    header("Content-Disposition: attachment; filename=\"$filename\"");
    header("Content-Type: application/vnd.ms-excel");
    $sql5 = "SELECT c.barcode,c.end_date as 'DATE OUT' FROM conveyor c 
    LEFT JOIN so_number s ON c.so_number = s.so_number 
    WHERE c.end_date IS NOT NULL AND s.status = 'pending'  AND 
    c.end_date > CURDATE()
    ORDER BY c.end_date DESC";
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