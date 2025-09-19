<?php
session_start();
include("../connection/connection.php");


$sonum =  stripslashes($_POST['so_number']);
$sonum = mysqli_real_escape_string($con, $sonum);
/*	$stmt = $con->prepare("SELECT i.*, mt.*, b.*, b.mer_boc_id, b.mer_boc_file, cl.category_name
                      FROM merchandising_task mt
                      LEFT JOIN boc_mer b ON mt.item_number = b.item_number
                      LEFT JOIN item i ON i.item_number = b.item_number
                      LEFT JOIN category_lvl cl ON mt.Category_Id = cl.categoryId
                      WHERE mt.so_number = ? AND i.is_bocUpload = 'yes' AND mt.department_Id = 1 AND i.so_number = ?");
$stmt->bind_param("ss", $sonum, $sonum);
*/
$stmt = $con->prepare("SELECT i.*, mt.*, b.*, b.mer_boc_id, cl.category_name, 
       GROUP_CONCAT(DISTINCT CONCAT(b2.item_number, ':', b2.mer_boc_file, ':', b2.mer_boc_id, ':', b2.mer_edit_DT) ORDER BY b2.item_number SEPARATOR '<br/>') as merged_boc_files
	   FROM merchandising_task mt
	   LEFT JOIN boc_mer b ON mt.item_number = b.item_number
	   LEFT JOIN item i ON i.item_number = b.item_number
	   LEFT JOIN category_lvl cl ON mt.Category_Id = cl.categoryId
	   LEFT JOIN boc_mer b2 ON mt.item_number = b2.item_number AND mt.so_number = b2.so_number
	   WHERE mt.so_number = ? AND i.is_bocUpload = 'yes' AND mt.department_Id = 1 AND i.so_number = ?
	   GROUP BY i.item_number, mt.so_number");
$stmt->bind_param("ss", $sonum, $sonum);
$stmt->execute();
$result = $stmt->get_result();
if (mysqli_num_rows($result) > 0) {
  while ($row = mysqli_fetch_assoc($result)) {
    echo  '<tr class="even gradeA">';
?>
    <td>
      <input type="checkbox" style="padding: 10px; left:25%;" name="check" id="check" class="ui-checkbox" value="<?php echo $row['item_number'] ?>">
    </td>
    <td><?php echo $row['item_number'] ?></td>
    <td><?php echo $row['qty'] ?></td>
    <td><?php echo $row['category_name'] //($row['category_name'] ?? '') ?></td>
    <td><?php echo $row['section'] ?></td>
    <td><?php echo $row['lcf'] ?></td>
    <td><?php echo $row['ium'] ?></td>
    <td><?php echo $row['panel_desc'] ?></td>
    <td><?php echo $row['prod_line'] ?></td>
    <!-- use this to format -->
    <td><?php echo date('m/d/Y h:i A', strtotime($row['mer_date_time'])) ?></td>

    <td>
      <button type="button" class="btn-primary" data-toggle="modal" data-target="#anotherModal<?php echo $row['item_number'] ?>">
        View Files
      </button>
      <!--this is the modal -->
      <!-- also conflict in the modal for upload -> cant belive this is the issue -> tabindex="-1" role="dialog" aria-labelledby="anotherModalLabel" aria-hidden="true" -->
      <div class="modal fade" id="anotherModal<?php echo $row['item_number'] ?>">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="anotherModalLabel">List of files for this item number</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <table class="table">
                <thead>
                  <tr>
                    <th>File Name</th>
                    <th>Date Change</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <?php
                $date = $row['mer_edit_DT'];
                if ($date == "0000-00-00 00:00:00") {
                  echo '<h5><p>Date edited: No Record of Edit</p></h5>';
                } else {
                  echo '<h5><p>Date edited:' . date('m/d/Y h:i A', strtotime($date)) . '</p></h5>';
                }
                ?>
                <tbody>
                  <?php
                  //issue in delete button counter conflict in the upload
                  // var_dump($row['merged_boc_files']);
                  $soContain = $sonum; //use $sonum instead of row so_number because
                  $fileNames = explode('<br/>', $row['merged_boc_files']);
                  // var_dump($fileNames);
                  // var_dump($soContain);	
                  foreach ($fileNames as $fileName) {
                    list($itemNumber, $file, $id, $date, $time, $sec) = explode(':', $fileName);
                    echo '<tr id="row' . $id . '">' .
                      '<td><a class="btn btn-mini btn-info" id="boc_file' . $itemNumber . '" onclick="viewBoc(\'' . $itemNumber . '\', \'' . $file . '\')">' . $file . '</a></td>' .
                      '<td>' . ($date == '0000-00-00' || $time == '00' || $sec == '00'  ? 'No changes happen' : date('m/d/Y h:i A', strtotime("$date:$time:$sec"))) . '</td>' .
                      '<td hidden>' . $id . '</td>' .
                      '<td><button class="btn btn-mini btn-danger" data-file="' . $file . '" onclick="deleteRecord(' . $id . ', ' . $itemNumber . ', \'' . $soContain . '\', this)">Delete</button> </td>';
                    echo '</tr>';
                  }
                  ?>
                </tbody>
              </table>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>
    </td>
    <!--//x//x//x// -->

<?php
    echo '</tr>';
  }
}
?>
<script>
  function deleteRecord(id, itemNumber, soContain, buttonElement) {
    Swal.fire({
      title: 'Are you sure?',
      text: 'You won\'t be able to revert this!',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, delete it!',
      input: 'textarea',
      inputPlaceholder: 'Enter a reason for delete',
      inputValidator: (value) => {
        if (!value) {
          return 'You need to enter a reason for deletion!'
        }
      }
    }).then((result) => {
      if (result.isConfirmed) {
        console.log(id);
        console.log(itemNumber);
        console.log(soContain);
        console.log(result.value);
        console.log($(buttonElement).data('file')); // Log the file name i literally need this
        //reason: result.value,
        $.ajax({
          url: 'process_mer/boc_delete_specific.php',
          type: 'POST',
          data: {
            id: id,
            itemNumber: itemNumber,
            soContain: soContain,
            reason: result.value, // Append the reason for deletion to the data object
            file: $(buttonElement).data('file') // Append the file name to the data object
          },
          success: function(response) {
            // If the request is successful, remove the row from the table
            $('tr#row' + id).remove();
            console.log(response);
          }
        });
      }
    });
  }
</script>
<style type="text/css">
  .swal2-container {
    z-index: 999999 !important;
    /* the other modal z index is 999999 so i increase this a lot */
  }
</style>


<style type="text/css">
  /*	.modal {
  display: flex !important;
  justify-content: center;
  align-items: center;
  margin-top: 10%;
}

.modal-dialog {
  margin: 0;
  width: 100%;
  max-width: 800px;
}

@media (min-width: 576px) {
  .modal-dialog {
    max-width: 500px;
  }
}

@media (min-width: 768px) {
  .modal-dialog {
    max-width: 800px;
  }
} */
</style>
<style type="text/css">
  /* all of this is for the checkbox only :) */
  .ui-checkbox {
    --primary-color: #1677ff;
    --secondary-color: #fff;
    --primary-hover-color: #4096ff;
    /* checkbox */
    --checkbox-diameter: 20px;
    --checkbox-border-radius: 5px;
    --checkbox-border-color: #d9d9d9;
    --checkbox-border-width: 1px;
    --checkbox-border-style: solid;
    /* checkmark */
    --checkmark-size: 1.2;

  }

  .ui-checkbox,
  .ui-checkbox *,
  .ui-checkbox *::before,
  .ui-checkbox *::after {
    -webkit-box-sizing: border-box;
    box-sizing: border-box;
  }

  .ui-checkbox {

    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    width: var(--checkbox-diameter);
    height: var(--checkbox-diameter);
    border-radius: var(--checkbox-border-radius);
    background: var(--secondary-color);
    border: var(--checkbox-border-width) var(--checkbox-border-style) var(--checkbox-border-color);
    -webkit-transition: all 0.3s;
    -o-transition: all 0.3s;
    transition: all 0.3s;
    cursor: pointer;
    position: relative;
  }

  .ui-checkbox::after {

    content: "";
    position: absolute;
    top: 0;
    left: 0;
    /*background: yellow;*/
    right: 0;
    bottom: 0;
    -webkit-box-shadow: 0 0 0 calc(var(--checkbox-diameter) / 2.5) var(--primary-color);
    box-shadow: 0 0 0 calc(var(--checkbox-diameter) / 2.5) var(--primary-color);
    border-radius: inherit;
    opacity: 0;
    -webkit-transition: all 0.5s cubic-bezier(0.12, 0.4, 0.29, 1.46);
    -o-transition: all 0.5s cubic-bezier(0.12, 0.4, 0.29, 1.46);
    transition: all 0.5s cubic-bezier(0.12, 0.4, 0.29, 1.46);
  }

  .ui-checkbox::before {

    top: 40%;
    left: 50%;
    content: "";
    position: absolute;
    width: 4px;
    height: 7px;
    border-right: 2px solid var(--secondary-color);
    border-bottom: 2px solid var(--secondary-color);
    -webkit-transform: translate(-50%, -50%) rotate(45deg) scale(0);
    -ms-transform: translate(-50%, -50%) rotate(45deg) scale(0);
    transform: translate(-50%, -50%) rotate(45deg) scale(0);
    opacity: 0;
    -webkit-transition: all 0.1s cubic-bezier(0.71, -0.46, 0.88, 0.6), opacity 0.1s;
    -o-transition: all 0.1s cubic-bezier(0.71, -0.46, 0.88, 0.6), opacity 0.1s;
    transition: all 0.1s cubic-bezier(0.71, -0.46, 0.88, 0.6), opacity 0.1s;
  }

  /* actions */

  .ui-checkbox:hover {

    border-color: var(--primary-color);
  }

  .ui-checkbox:checked {
    background: green;
    /*background: var(--primary-color);*/
    border-color: transparent;
  }

  .ui-checkbox:checked::before {
    opacity: 1;
    -webkit-transform: translate(-50%, -50%) rotate(45deg) scale(var(--checkmark-size));
    -ms-transform: translate(-50%, -50%) rotate(45deg) scale(var(--checkmark-size));
    transform: translate(-50%, -50%) rotate(45deg) scale(var(--checkmark-size));
    -webkit-transition: all 0.2s cubic-bezier(0.12, 0.4, 0.29, 1.46) 0.1s;
    -o-transition: all 0.2s cubic-bezier(0.12, 0.4, 0.29, 1.46) 0.1s;
    transition: all 0.2s cubic-bezier(0.12, 0.4, 0.29, 1.46) 0.1s;
  }

  .ui-checkbox:active:not(:checked)::after {
    -webkit-transition: none;
    -o-transition: none;
    -webkit-box-shadow: none;
    box-shadow: none;
    transition: none;
    opacity: 1;
  }
</style>











<script>
  //eto yun once na click ang button yun pdf ay ma view
  /*	function viewBoc(mer_boc_id){
				var files = $('#boc_file'+mer_boc_id).html();
				window.open("mer_view_boc.php?filename="+files);
		}
*/
  function viewBoc(mer_boc_id, fileName) {
    window.open("mer_view_boc.php?filename=" + fileName + "&id=" + mer_boc_id, '_blank');
  }
</script>