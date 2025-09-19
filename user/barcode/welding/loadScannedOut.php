<?php
  session_start();
  include("../../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="welding"){
	  include("include/cookie.php");
      $filename = "Welding Scanned out Barcode.xls"; // File Name
    // Download file
    header("Content-Disposition: attachment; filename=\"$filename\"");
    header("Content-Type: application/vnd.ms-excel");
    $sql5 = "SELECT 
                w.barcode,
                w.`end_date` 
            FROM
                welding w 
                LEFT JOIN so_number s 
                ON w.so_number = s.so_number 
            WHERE w.end_date IS NOT NULL 
                AND s.status = 'pending' 
                AND w.end_date > CURDATE() 
            ORDER BY w.end_date DESC ";
    $result5 = mysqli_query($con,$sql5);
    $countItemParts = mysqli_num_rows($result5);
    if($countItemParts!=0){
          // Write data to file
        $flag = false;
          while($row = mysqli_fetch_assoc($result5)){
              if (!$flag) {
                // display field/column names as first row
                echo implode("\t", array_keys($row)) . "\r\n";
                $flag = true;
              }
              echo implode("\t", array_values($row)) . "\r\n";
          }
        }
                      
    }
  ?>