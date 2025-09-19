<?php
session_start();
include("../../../connection/connection.php");
if (isset($_SESSION['username']) && $_SESSION['department'] == "warehouse") {
    if (isset($_GET['so_number'])) {

       $so_number = $_GET['so_number'];
       $item_number = $_GET['item_number'];
       ?>

       <link rel="stylesheet" href="css/bootstrap.min.css" />
       <link rel="stylesheet" href="css/bootstrap-responsive.min.css" />

       <link rel="stylesheet" href="css/matrix-style.css" />
       <link rel="stylesheet" href="css/matrix-media.css" />
       <link href="font-awesome/css/font-awesome.css" rel="stylesheet" />

       <h3>SO NUMBER: <?php echo $so_number ?></h3> <h3>ITEM NUMBER: <?php echo $item_number ?></h3>
       <table  id="mytable6"  class="table table-bordered">
        <thead>
            <tr>
                <th></th>
                <th>PO NUMBER</th>
                <th>STATUS</th>
                <th>ETAC DATE</th>
                <th>RR NUMBER</th>
                <th>SUPPLIER</th>
            </tr>
        </thead>
        <tbody>
            <?php

            $sql = "
            SELECT
            ep.po_number,
            ep.po_status,
            GROUP_CONCAT(DISTINCT rr.rr_number SEPARATOR ', ') AS more_rr,
            rr.remarks,
            po.etac,
            po.supplier
            FROM
            mer_ppic ep
            LEFT JOIN merchandising_task mt
            ON ep.so_number = mt.so_number AND ep.item_number = mt.item_number
            LEFT JOIN mer_po po ON ep.po_number = po.po_number
            LEFT JOIN mer_rr rr ON ep.po_number = rr.po_number AND ep.so_number = rr.so_number AND ep.item_number = rr.item_number
            WHERE ep.so_number = '$so_number' AND ep.item_number = '$item_number'
            GROUP BY ep.po_number
            ";
            $result = $con->query($sql);
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $lock = $row['po_status'];
                          //  $_SESSION['item_number'] = $item_number;
                    ?>
                    <tr>
                     <?php  if($lock == 'Completed'){ ?>
                         <td><div class="center-checkbox"><i class="icon icon-lock" style="font-size: 2em;"></i></div></td>
                     <?php  }else{ ?>
                        <td><div class="center-checkbox">
                            <input type="checkbox" id="mycheckis_so_base" class="mycheckis_so_base ui-checkbox" name="mycheckis_po" value="<?php echo $so_number ?>">
                        </div></td>
                    <?php  } ?>


                    <td><?php echo $row['po_number']//1 ?></td>
                    <td><?php echo $row['po_status']//2 ?></td>
                    <td><?php echo $row['etac']//3 ?></td>
                    <td><?php echo $row['more_rr']//4 ?></td>
                    <td><?php echo $row['supplier']//5 ?></td>

                </tr>
                <?php
            }
        }
        ?>
    </tbody>
</table>
<div class="modal fade" id="remarksModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Remarks</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
      </button>
  </div>
  <div class="modal-body">
    <table>
        <tbody id="remarksModalBody">

        </tbody>
    </table>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
</div>
</div>
</div>
</div><script>
    document.querySelectorAll('table tbody .show-remarks-btn').forEach(button => {
      button.addEventListener('click', () => {
        const row = button.closest('tr');
        const boRemarks = row.querySelector('#remarks-trig').textContent.trim();
        document.querySelector('#remarksModalBody').textContent = boRemarks;
        e.stopPropagation();
        const modal = new bootstrap.Modal(document.getElementById('remarksModal'));
        modal.show();
    });

  });
</script>
<button type="button" id="btn-check_6" title="CHECK ALL" data-toggle="tooltip"><span id="boot-icon" class="bi bi-check-square"></span></button>
<button type="button" id="btn-uncheck_6" title="UNCHECK ALL" data-toggle="tooltip"><span class="bi bi-square"></span></button>

<script>
  $(document).ready(function() {
    $('#btn-check_6').click(function() {
        $('#tab6 #mytable6 input[type="checkbox"]').prop('checked', true).trigger('change');
    });

    $('#btn-uncheck_6').click(function() {
        $('#tab6 #mytable6 input[type="checkbox"]').prop('checked', false).trigger('change');
    });
});
</script>
<!--end-Footer-part-->

<script src="js/jquery.min.js"></script>
<script src="js/jquery.ui.custom.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        var trans = $('#trans').dataTable({
            "bJQueryUI": true,
            "sPaginationType": "full_numbers",
            "sDom": '<""l>t<"F"fp>'
        });

        var table6 = $('#mytable6').DataTable({
            "bJQueryUI": true,
            "sPaginationType": "full_numbers",
            "sDom": '<""l>t<"F"fp>'
        });
    })
</script>

<?php
}else {
    header("location:../index.php");
}
}
?>
