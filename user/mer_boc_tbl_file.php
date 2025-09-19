<?php
	session_start();
	include("../connection/connection.php");

$sonum =  stripslashes($_POST['so_number']);
$sonum = mysqli_real_escape_string($con, $sonum);

//var_dump($sonum);
$stmt = $con->prepare("
SELECT 
  b.mer_boc_file,
  IF(COUNT(DISTINCT b2.item_number) > 1, 
     GROUP_CONCAT(DISTINCT b2.item_number ORDER BY b2.item_number SEPARATOR '<br/>'), 
     b2.item_number) as item_numbers, 
  COUNT(DISTINCT b2.item_number) as item_count
FROM merchandising_task mt
LEFT JOIN boc_mer b ON mt.item_number = b.item_number AND mt.so_number = b.so_number
LEFT JOIN item i ON i.item_number = b.item_number
LEFT JOIN boc_mer b2 ON mt.item_number = b2.item_number
LEFT JOIN category_lvl cl ON mt.Category_Id = cl.categoryId
WHERE mt.so_number = ? AND i.is_bocUpload = 'yes' AND mt.department_Id = 1 AND i.so_number = ?
GROUP BY b.mer_boc_file
ORDER BY item_count
");

$stmt->bind_param("ss", $sonum, $sonum);
$stmt->execute();
$result = $stmt->get_result();
?> 
<div id="boc_files" style="height: 200px; overflow-y: auto;">
  <table><?php
  if (mysqli_num_rows($result) > 0) {
    echo '<thead><tr><th>File Name</th><th>Item Count</th></tr></thead><tbody>';
    while ($row = mysqli_fetch_assoc($result)) {
      echo '<tr>'."\n";
      echo '  <td>'."\n";
      echo '    <div id="boc_files' . $row['mer_boc_file'] . '">'."\n";
      echo '      <a class="btn btn-mini btn-info" id="boc_file' . $row['mer_boc_file'] . '" onClick="viewBoc(\'' . $row['mer_boc_file'] . '\', \'' . $row['mer_boc_file'] . '\')">' . $row['mer_boc_file'] . '</a>'."\n";
      echo '    </div>'."\n";
   //   var_dump($sonum);
      echo '  </td>'."\n";
//file compilation
     echo '<td>'."\n";
echo '  <small>'."\n";
echo '    <a class="btn btn-mini btn-info boc-item-link" data-item-numbers="' . htmlspecialchars($row['item_numbers']) . '" data-toggle="modal" data-target="#bocItemModal">' . $row['item_count'] . '</a>'."\n";
echo '  </small>'."\n";
echo '</td>'."\n";

      echo '</tr>'."\n";
    }
    echo '</tbody>';
  }
?>
</div>
</table>
</div>
</div>

<div id="bocItemModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="bocItemModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="bocItemModalLabel">Item Numbers</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <ul id="bocItemList"></ul>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
  $(document).ready(function() {
    $('.boc-item-link').click(function(e) {
        e.preventDefault();
        var data = $(this).data('item-numbers');
        if (typeof data === 'string') {
            var itemNumbers = data.split(/\s*<br\s*\/>\s*/).filter(function(itemNumber) {
                return itemNumber.trim() !== ''
            });
        } else {
            var itemNumbers = data;
        }
        //console.log(itemNumbers);
        var sortedItemNumbers = (Array.isArray(itemNumbers) ? itemNumbers : [itemNumbers]).map(function(itemNumber) {
            return parseInt(itemNumber, 10);
        }).sort(function(a, b) {
            return a - b;
        }).map(function(sortedNumber) {
            return sortedNumber.toString();
        });
        // for the vertical and horizontal range sa madaling salita eto yun slide scroll at scroll top and bottom
        var gridItems = '';
        for (var i = 0; i < sortedItemNumbers.length; i += 20) {
            var rowItems = sortedItemNumbers.slice(i, i + 20).join(' , ');
            gridItems += `<div class="row"> <p class="col">${rowItems}</p> </div>`;
        }

        $('#bocItemList').html(gridItems);
        $('#bocItemModalLabel').text('File that use this Item Numbers (' + sortedItemNumbers.length + ')');
        $('#bocItemModal').modal('show');
        e.stopPropagation();//this will prevent the modal to close within 1 second it opens
    });
  });
</script>
