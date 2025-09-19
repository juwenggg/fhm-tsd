<?php
	session_start();
	include("../../connection/connection.php");
	include("include/functions.php");
	 if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend1"){
?>
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>BARCODE</th>
            <th>REMARKS</th>
            <th>REJECT ACCEPTED DATE</th>
            <th>REJECT ACCEPTED BY</th>
            <th>REPORTED BY</th>
            <th>PROCESS</th>
            <th>ACTION</th>
        </tr>
    </thead>
    <tbody>
        <?php
			$sql = "Select * from reject_history";
			$query = mysqli_query($con,$sql);
			$count = mysqli_num_rows($query);
			if($count!=0){
				while($row = mysqli_fetch_assoc($query)){
			?>
        <tr>
            <td><?php echo $row['barcode'] ?></td>
            <td><?php echo wordwrap($row['remarks'],20,"<br>\n",true) ?></td>
            <td><?php echo $row['reject_date'] ?></td>
            <td><?php echo strtoupper(getUsername($con,$row['reject_by'])) ?></td>
            <td><?php echo strtoupper(getUsername($con,$row['reported_by'])) ?></td>
            <td><?php echo strtoupper($row['department']) ?></td>
            <td>
                <?php if($row['department']=='metal'){ ?>
                <input type="button" id="reject" class="btn btn-danger" value="REJECT"
                    onclick="reject('<?php echo $row['barcode'] ?>','<?php echo $row['remarks'] ?>','<?php echo $row['department']; ?>','<?php echo $row['reported_by'];?>')">
                <?php } ?>
                &nbsp;&nbsp;<input type="button" onClick="release('<?php echo $row['barcode'] ?>')"
                    id="release<?php echo $row['barcode'] ?>" class="btn btn-info" value="RELEASE BARCODE">
            </td>
        </tr>
        <?php  
				}
			}
		?>
    </tbody>
</table>
<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Release Barcode</h4>
            </div>
            <div class="modal-body">
                <label>Barcode :
                    <input type="text" id="barocdeTxt" class="span11" readonly></label>
                <p>Select Process</p>
                <label>
                    <input type="checkbox" name="metal_forming" id="metal_forming" value="metal_forming" />
                    Metal Forming</label>
                <label>
                    <input type="checkbox" name="welding" id="welding" value="welding" />
                    Welding</label>
                <label>
                    <input type="checkbox" name="painting" id="painting" value="painting" />
                    Painting</label>
                <label>
                    <input type="checkbox" name="receiving" id="receiving" value="receiving" />FH Receiving
                </label>

                <input type="button" id="releaseBtn" class="btn btn-primary" value="RELEASE">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>

    </div>
</div>
<?php
	 }
?>
<script>
function release(barcode) {
    $('#myModal').modal();
    $('#barocdeTxt').val(barcode);
}

function reject(barcode, remarks, department, reportedBy) {
    var conf = confirm("Are you sure you want ot reject barcode :" + barcode + " ?");
    if (conf) {
        $.ajax({
            type: 'POST',
            url: 'process/rejectBarcode.php',
            data: {
                barcode: barcode,
                remarks: remarks,
                department: department,
                reportedBy: reportedBy
            },
            success: function(data) {
                alert('Successfully Rejected')
                location.reload(true);
            }
        })
    }
}
$(document).ready(function() {
	$('.table').DataTable();
    $('#releaseBtn').click(function(e) {
        e.preventDefault();
        var barcode = $('#barocdeTxt').val();
        var process = new Array();
        $('input[type=checkbox]:checked').each(function() {
            process.push($(this).val());
        });
        if (!$('input:checkbox').is(':checked')) {
            alert('Please select process!')
        } else {
            $.ajax({
                type: 'POST',
                url: 'process/releaseBarcode.php',
                data: {
                    barcode: barcode,
                    'process[]': process
                },
                success: function(data) {
                    alert('Successfully Released')
                    $('tr:contains(' + barcode + ')').children().hide('slow');
                    $('#myModal').modal('toggle');
                }
            })
        }
    })
})
</script>