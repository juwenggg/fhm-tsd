<?php
include('dbconnection.php');


if (isset($_GET['so_number'])) {
    $so_number = $_GET['so_number'];

   
    $query = "SELECT DISTINCT i.item_number 
              FROM so_number s 
              LEFT JOIN item i ON s.so_number = i.so_number 
              WHERE s.so_number = ?";


    if ($stmt = $conn->prepare($query)) {

        $stmt->bind_param("s", $so_number);
        

        $stmt->execute();
        

        $result = $stmt->get_result();
  
        $items = [];
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }


        echo json_encode($items);
    } else {

        echo json_encode(["error" => "Failed to retrieve item numbers"]);
    }
}


$conn->close();
?>
