<?php
session_start();
include("../../../connection/connection.php");
if (isset($_SESSION['username']) && $_SESSION['department'] == "warehouse") {
    if (isset($_GET['po_number'])) {

        $po_number = $_GET['po_number'];

?>


        <link rel="stylesheet" href="css/bootstrap.min.css" />
        <link rel="stylesheet" href="css/bootstrap-responsive.min.css" />

        <link rel="stylesheet" href="css/matrix-style.css" />
        <link rel="stylesheet" href="css/matrix-media.css" />
        <link href="font-awesome/css/font-awesome.css" rel="stylesheet" />

        <h2>PO NUMBER: <?php echo $po_number ?></h2>
        <table  id="mytable6"  class="table table-bordered">
        <thead>
                <tr>
                    <th></th>
                    <th>SO NUMBER</th>
                    <th>ITEM NUMBER</th>
                    <th>STATUS</th>
                    <th>PROJECT <br> NAME</th>
                    <th>CUSTOMER <br> NAME</th>
                    <th>PANEL <br> DESCRIPTION</th>
                    <th>QTY</th>
                    <th>UNIT PRICE</th>
                    <th>CATEGORY</th>
                    <th>RR NUMBER</th>
                    <th hidden></th>
                    <th>RR REMARKS</th>
                </tr>
            </thead>
            <tbody>
                <?php
            
                $sql = "
                        SELECT 
                        ep.so_number,
                        ep.item_number,
                        ep.po_status,
                        ep.bo_remarks,
                        s.prject_name,
                        s.cust_name,
                        i.panel_desc,
                        i.qty,
                        i.unit_price,
                        i.category_item,
                        GROUP_CONCAT(DISTINCT rr.rr_number SEPARATOR ', ') AS more_rr,
                        rr.remarks
                        FROM 
                        mer_ppic ep
                        LEFT JOIN item i 
                        ON ep.so_number = i.so_number AND ep.item_number = i.item_number
                        LEFT JOIN so_number s 
                        ON ep.so_number = s.so_number
                        LEFT JOIN merchandising_task mt
                        ON ep.so_number = mt.so_number AND ep.item_number = mt.item_number
                        LEFT JOIN mer_rr rr ON ep.po_number = rr.po_number AND ep.so_number = rr.so_number AND ep.item_number = rr.item_number
                        WHERE ep.po_number = '$po_number'
                        GROUP BY ep.so_number, ep.item_number
                        ";
                $result = $con->query($sql);
                if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $item_number = $row['item_number'];
                            $lock = $row['po_status'];
                          //  $_SESSION['item_number'] = $item_number;
                    ?>
                        <tr>
                                     <?php  if($lock == 'Completed'){ ?>
                                                             <td> <p hidden>this is sort</p><div class="center-checkbox"><i class="icon icon-lock" style="font-size: 2em;"></i></div></td>
                                                         <?php  }else{ ?>
                                <td><div class="center-checkbox">
                                <input type="checkbox" id="mycheckis_po" class="mycheckis_po ui-checkbox" name="mycheckis_po" value="<?php echo $po_number ?>">
                                </div></td>
                            <?php  } ?>


                            <td><?php echo $row['so_number']//1 ?></td>
                            <td><?php echo $row['item_number']//2 ?></td>
                            <td><?php echo $row['po_status']//3 ?></td>
                            <td><?php echo $row['prject_name'] ?></td>
                            <td><?php echo $row['cust_name']  ?></td> 
                            <td><?php echo $row['panel_desc']  ?></td>
                            <td><?php echo $row['qty'] ?></td>
                            <td><?php echo number_format($row['unit_price'],2) ?></td>
                            <td><?php echo $row['category_item'] ?></td>
                            <td><?php echo $row['more_rr'] ?></td>
                                <td id="remarks-trig" hidden><?php echo $row['remarks'] //11 ?></td>
                            <td><button type="button" class="btn btn-primary show-remarks-btn" data-toggle="modal" data-target="#remarksModal">view</button>
                                                    </td>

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
                                    //issue in the js of bootstrap try to fix later
                                document.querySelectorAll('table tbody .show-remarks-btn').forEach(button => {
                                  button.addEventListener('click', () => {
                                    // Get the parent row of the button

                                    const row = button.closest('tr');

                                    // Get the bo_remarks value from the row
                                    const boRemarks = row.querySelector('#remarks-trig').textContent.trim();

                                    // Set the modal body text to the bo_remarks value
                                    document.querySelector('#remarksModalBody').textContent = boRemarks;
                                    e.stopPropagation();
                                    // Show the modal
                                    const modal = new bootstrap.Modal(document.getElementById('remarksModal'));
                                modal.show();
                                  });

                                });
                                </script>
                                    <button type="button" id="btn-check_6" title="CHECK ALL" data-toggle="tooltip"><span id="boot-icon" class="bi bi-check-square"></span></button>
                                    <button type="button" id="btn-uncheck_6" title="UNCHECK ALL" data-toggle="tooltip"><span class="bi bi-square"></span></button>

                                    <script>
                                      $(document).ready(function() {
                                        //put trigger change to be identified
                                        $('#btn-check_6').click(function() {
                                            $('#tab6 #mytable6 input[type="checkbox"]').prop('checked', true).trigger('change'); // Target checkboxes within the specific table
                                        });

                                        $('#btn-uncheck_6').click(function() {
                                            $('#tab6 #mytable6 input[type="checkbox"]').prop('checked', false).trigger('change'); // Target checkboxes within the specific table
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

    } else {
        header("location:../index.php");
    }
}
?>