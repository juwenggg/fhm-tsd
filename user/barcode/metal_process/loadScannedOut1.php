<?php
  session_start();
  include("../../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="metal"){
	  include("include/cookie.php");
      $filename = "Metal forming released barcodes.xls"; // File Name
    // Download file
    header("Content-Disposition: attachment; filename=\"$filename\"");
    header("Content-Type: application/vnd.ms-excel");
    $sql5 = "	SELECT m.barcode , m.end_date  as 'Date Out'
    FROM metal_forming m 
    LEFT JOIN so_number s ON m.so_number = s.so_number 
    WHERE m.end_date IS NOT NULL AND s.status = 'pending' 
    ORDER BY m.end_date DESC";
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