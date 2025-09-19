<?php
  session_start();
  include("../connection/connection.php");
  include("../include/functions.php");
  $mo_number = $_POST['mo_number'];
  
  $sql1 = "Select pdf_file from mo_file WHERE mo_number = '$mo_number'";
  $query1 = mysqli_query($con,$sql1);
  $count1 = mysqli_num_rows($query1);
  if($count1!=0){
	  while($row1 = mysqli_fetch_assoc($query1)){
  ?>
	  <a href="#" onClick="view_pdf('<?php echo  $row1['pdf_file']; ?>')" class="btn btn-block span4"><?php echo  $row1['pdf_file']; ?></a>
  <?php   		
	  }
  }
  ?>
<script>
function view_pdf(id_value){
  window.open("so_process/view_pdf.php?filename="+id_value);
}
</script>