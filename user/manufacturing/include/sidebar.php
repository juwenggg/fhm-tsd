<div id="sidebar"><a href="#" class="visible-phone"><i class="icon icon-home"></i> Dashboard</a>
    <ul>
        <li><a href="index.php"><i class="icon icon-home"></i> <span>Dashboard</span></a> </li>
        <li><a href="fabricate.php"><i class="icon  icon-cogs"></i> <span>Fabrication (From Accubend)</span><span
                    id="total" class="label label-important"></span></a> </li>
        <li><a href="stockedFabricate.php"><i class="icon-briefcase"></i> <span>Stocked Metal Parts</span><span
                    id="stocked" class="label label-important"></span></a></li>
        <li class="submenu"> <a href="#"><i class="icon icon-tasks"></i><span>FPFT</span></a>
            <ul>
                <?php
                // Query to count items with "returned" status
                $count_query = "SELECT COUNT(*) as returned_count 
									FROM fpft_header AS iph 
									LEFT JOIN user AS u ON iph.prepared_by = u.user_id
									WHERE qa_status = 'returned' 
									AND u.department = '{$_SESSION['department']}'";

                $count_result = mysqli_query($con, $count_query);
                $count_row = mysqli_fetch_assoc($count_result);
                $returned_count = $count_row['returned_count'];

                // Display the tab with counter
                ?>
                <li><a href="fhm_main.php">FPFT Form
                        <?php if ($returned_count > 0): ?>
                            <span class="label label-important"><?php echo $returned_count; ?></span>
                        <?php endif; ?>
                    </a></li>
                <li><a href="fhm_list.php">FPFT List</a></li>
                <li><a href="fhm_reported.php">Reported Missing/Lacking <span id="missing_lacking"
                            class="label label-important"></span></a></li>
                <li><a href="fhm_analytics.php">View Analytics</a></li>
            </ul>
        </li>


        <!--<li class="submenu"> <a href="#"><i class="icon icon-list"></i> <span>Merchandising</span><span id="totalm"
                    class="label label-important"></span></a>
            <ul>
                <li><a href="material_issuance.php">FPFT <span id="mis"
                            class="label label-important"></span></a></li>
                <li><a href="stock_allocation.php">STOCK ALLOCATION <span id="sa"
                            class="label label-important"></span></a></li>
            </ul>
        </li>-->
        <li><a href="approved_control.php"><i class="icon-list-alt"></i> <span>List of Approved CTRL #</span></a> </li>
        <li><a id="overall" href="#"><i class="icon-magnet"></i> <span>Overall Transaction</span></a> </li>
        <li><a href="hold_item.php"><i class="icon icon-pause"></i> <span>Hold Item </span> <span
                    class="label label-important"></span></a></li>
        <li><a href="remarks_so.php"><i class="icon icon-pause"></i> <span>SO Item Remarks </span> <span
                    class="label label-important"></span></a></li>
        <!--<li><a href="mer_manufacturing.php"><i class="icon icon-pause"></i><span>Merchandise</span> <span
            class="label label-important"></span></a></li>-->
    </ul>
</div>

<style>
    .label-important {
        display: inline-block;
        margin-left: 5px;
        padding: 2px 6px;
        font-size: 11px;
        line-height: 14px;
        vertical-align: middle;
    }

    /* If you want to specifically target just the missing/lacking notification */
    #missing_lacking.label-important {
        position: relative;
        top: -1px;
        /* Fine-tune vertical alignment if needed */
    }
</style>
<script src="js/jquery.min.js"></script>
<script>
    load_notif();
    checkIfSessionActive();
    load_missing_lacking();
    //load_mis();
    //load_sa();
    //load_total();

    function load_notif() {
        //setInterval(
        $.ajax({
            type: 'post',
            url: 'process/countMfg.php',
            success: function (data) {
                if (data * 1 != 0) {
                    $('#stocked').html(data);
                } else {
                    $('#stocked').html('')
                }
            }
        })
        //,2000)
    }

    function load_missing_lacking() {
        $.ajax({
            type: 'post',
            url: 'process/count_missing_lacking.php',
            success: function (data) {
                if (data * 1 != 0) {
                    $('#missing_lacking').html(data);
                } else {
                    $('#missing_lacking').html('')
                }
            }
        })
    }

    function checkIfSessionActive() {
        //setInterval(
        $.ajax({
            type: 'post',
            url: 'process/check_session.php',
            success: function (data) {
                if (data == 1) {
                    window.location = "../../user/logout.php";
                }
            }
        })

        //,1000)
    }

    function load_mis() {
        $.ajax({
            type: 'post',
            url: 'process/merchandising_counter.php',
            data: {
                process: 1
            },
            success: function (data) {
                if (data * 1 != 0) {
                    $('#mis').html(data);
                } else {
                    $('#mis').html('')
                }
            }
        })
    }

    function load_sa() {
        //setInterval(
        $.ajax({
            type: 'post',
            url: 'process/merchandising_counter.php',
            data: {
                process: 2
            },
            success: function (data) {
                if (data * 1 != 0) {
                    $('#sa').html(data);
                } else {
                    $('#sa').html('')
                }
            }
        })
        //,2000)
    }

    /*function load_total() {
        var total = 0;
        //setInterval(
        var sa = $('#sa').html() * 1;
        var mis = $('#mis').html() * 1;
        total = sa + mis;
        if (total != 0) {
            $('#totalm').html(total);
        } else {
            $('#totalm').html('')
        }
        //,2000)
    }*/
</script>