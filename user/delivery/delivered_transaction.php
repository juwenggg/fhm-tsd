<?php
session_start();
include("../../connection/connection.php");
if (isset($_SESSION['username']) && $_SESSION['department'] == "delivery") {
    if (isset($_GET['so_number']) && isset($_GET['item_number'])) {

        $so_number = $_GET['so_number'];
        $item_number = $_GET['item_number'];

?>


        <link rel="stylesheet" href="css/bootstrap.min.css" />
        <link rel="stylesheet" href="css/bootstrap-responsive.min.css" />

        <link rel="stylesheet" href="css/matrix-style.css" />
        <link rel="stylesheet" href="css/matrix-media.css" />
        <link href="font-awesome/css/font-awesome.css" rel="stylesheet" />


        <table id="trans" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>SO NUMBER</th>
                    <th>ITEM NUMBER</th>
                    <th>CUSTOMER NAME</th>
                    <th>PROJECT NAME</th>
                    <th>PANEL DESCRIPTION</th>
                    <th>PRODUCT LINE</th>
                    <th style="background-color:#2ecc71;color:white">DR NUMBER</th>
                    <th style="background-color:#2ecc71;color:white">DR QTY</th>
                    <th style="background-color:#2ecc71;color:white">DELIVERED DATE</th>
                    <th>ACTION</th>
                </tr>
            </thead>
            <tbody id="results">
                <?php
                $sql = "
                        SELECT 
                            mq.*,
                            s.`so_number`,
                            s.`cust_name`,
                            s.`prject_name`,
                            i.panel_desc,
                            i.prod_line 
                        FROM
                            merchandising_dr mq 
                            LEFT JOIN so_number s 
                            ON mq.`so_number` = s.`so_number` 
                            LEFT JOIN item i 
                            ON mq.`so_number` = i.`so_number` 
                            AND mq.item_number = i.so_number 
                        WHERE mq.`is_delivered` = 1 
                            AND mq.`so_number` = '$so_number' 
                            AND mq.`item_number` = '$item_number'
                
                        ";
                $query = $con->query($sql);
                if ($query->num_rows > 0) {
                    while ($row = $query->fetch_assoc()) {
                ?>
                        <tr>
                            <td><?php echo $row['so_number'] ?></td>
                            <td><?php echo $row['item_number'] ?></td>
                            <td><?php echo $row['cust_name'] ?></td>
                            <td><?php echo $row['prject_name'] ?></td>
                            <td><?php echo $row['panel_desc'] ?></td>
                            <td><?php echo $row['prod_line'] ?></td>
                            <td style="background-color:#2ecc71;color:white"><?php echo $row['dr_number'] ?></td>
                            <td style="background-color:#2ecc71;color:white"><?php echo $row['qty'] ?></td>
                            <td style="background-color:#2ecc71;color:white"> <?php echo $row['date_delivered'] ?></td>
                            <td><?php if ($row['is_billed'] == 0) { ?><button class="btn btn-del_trans" data-transaction="<?php echo $row['merchandising_drid']; ?>" data-toggle="tooltip" title="Move to For Deliver"><i class="icon icon-undo"></i></button><?php } ?></td>
                        </tr>

                <?php
                    }
                }
                ?>

            </tbody>
        </table>





        <!--end-Footer-part-->

        <script src="js/jquery.min.js"></script>
        <script src="js/jquery.ui.custom.js"></script>
        <script src="js/bootstrap.min.js"></script>
        <script src="js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            $(document).ready(function() {

                $('[data-toggle="tooltip"]').tooltip();


                var trans = $('#trans').dataTable({
                    "bJQueryUI": true,
                    "sPaginationType": "full_numbers",
                    "sDom": '<""l>t<"F"fp>'
                });

                $('.btn-del_trans').click(function() {

                    var item_number = $(this).closest('tr').children().eq(1).html()
                    var so_number = $(this).closest('tr').children().eq(0).html()
                    Swal.fire({
                        title: "Are you sure?",
                        text: "You won't be able to revert this!",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Yes, confirm!"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                type: 'post',
                                url: 'process/merchandising.php',
                                data: {
                                    'process': 10,
                                    'transaction': $(this).data('transaction'),
                                    so_number:so_number,
                                    item_number:item_number
                                },
                                cache: false,
                                success: function(data) {
                                   location.reload(true);

                                },

                            })
                        }
                    })
                })
            })
        </script>
<?php

    } else {
        header("location:../index.php");
    }
}
?>