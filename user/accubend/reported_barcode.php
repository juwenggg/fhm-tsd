<?php
  session_start();
  include("../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend1"){
	  include("include/cookie.php");
	  include('include/functions.php')

?>

<div class="row-fluid">
    <div class="span12">
        <div class="widget-box">
            <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                <h5>Reported Barcode</h5>
            </div>
            <div id="reportedbarcode" class="widget-content table-responsive" style="height:300px; overflow-y:scroll">
            </div>
        </div>
    </div>
    <div class="row-fluid">
        <div class="span12">
            <div class="widget-box">
                <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                    <h5>REJECTED ITEMS</h5>
                </div>
                <div class="widget-content table-responsive" style="height:700px; overflow-y:scroll" id="loadRejected">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>BARCODE</th>
                                <th>REMARKS</th>
                                <th>REJECTED DATE</th>
                                <th>DEPARTMENT</th>
                                <th>REPORTED BY</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php
					$sql = "Select * from rejected";
					$result = mysqli_query($con,$sql);
					$count = mysqli_num_rows($result);
					while($row = mysqli_fetch_assoc($result)){
				?>
                            <tr>
                                <td><?php echo  $row['barcode']; ?></td>
                                <td><?php echo $row['remarks']; ?></td>
                                <td><?php echo $row['reject_date']; ?></td>
                                <td><?php echo $row['department']; ?></td>
                                <td><?php echo strtoupper(getUsername($con,$row['reportedBy'])); ?></td>
                            </tr>
                            <?php
					}
				?>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>


<script>
$(document).ready(function() {
    $('#reportedbarcode').load('load_reported.php');
    $('.table').DataTable()


})
</script>
<?php
  }else{
	  header("location:../../index.php");
  }
?>