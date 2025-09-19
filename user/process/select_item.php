 <?php
 session_start();
 include("../../connection/connection.php");
 
 
 $sql = "Select * from delivery";
 $result = mysqli_query($con,$sql);
 while($row = mysqli_fetch_assoc($result)){
	 echo $row['qty'];
 	 
 }