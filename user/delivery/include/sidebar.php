<div id="sidebar"><a href="#" class="visible-phone"><i class="icon icon-home"></i> Dashboard</a>
    <ul>
        <li><a href="index.php"><i class="icon icon-home"></i> <span>QA STATUS</span></a> </li>
        <li><a href="delivery_receipt.php"><i class="icon  icon-legal"></i> <span>For DR</span><span id="fordr" class="label label-important"></span></a> </li>
        <li><a href="update_drnumber.php"><i class="icon  icon-pencil"></i> <span>UPDATE DR NUMBER</span></a> </li>
        <li><a href="dr_number.php"><i class="icon  icon-reorder"></i> <span>DR NUMBER LIST</span></a> </li>
        <!--<li><a href="merchandising.php"><i class="icon icon-shopping-cart"></i> <span>MERCHANDISING</span>
		<span id="merchandising" class="label label-important"></span></a> 
	 </li>-->
        <li class="submenu"> <a href="#"><i class="icon icon-list"></i> <span>MERCHANDISING</span><span id="totalm" class="label label-important"></span></a>
            <ul>
                <li><a href="schedule.php"><span>CREATE SCHEDULE</span> <span id="ssc" class="label label-important"></span></a></li>
                <li><a href="delivery_sched.php">DELIVERY SCHEDULE</a></li>
                <!--<li><a href="dr_list.php">DR LIST<span id="mdr" class="label label-important"></span></a></li>-->
                <li><a href="merchandising_delivery.php">FOR DELIVER <span id="fd" class="label label-important"></span></a></li>
                <li><a href="merchandising_delivered.php">DELIVERED LIST <span class="label label-important"></span></a>
                </li>
            </ul>
        </li>
        <!--<li><a href="manage_dr.php"><i class="icon icon-edit"></i> <span>MANAGE DR MERCHANDISING</span></a>-->
        </li>
        <li class="submenu"> <a href="#"><i class="icon icon-tasks"></i> <span>BUSDUCT</span> <span id="label_bd" class="label label-important"></span></a>
            <ul>
                <li><a href="busduct_delivery.php">For Deliver</a></li>
                <li><a href="bddelivery_list.php">Delivered List</a></li>
            </ul>
        </li>
        <li><a href="for_deliver.php"><i class="icon icon-plane"></i> <span>FOR DELIVERY</span><span id="forD" class="label label-important"></span></a> </li>
        <li><a href="target_schedule.php"><i class="icon icon-plane"></i> <span>DELIVERY SCHEDULE</span><span id="forD" class="label label-important"></span></a> </li>
        <li><a href="delivered_list.php"><i class="icon icon-truck"></i> <span>LIST OF DELIVERED ITEM</span></a> </li>
        <li><a href="item_status.php"><i class="icon  icon-signal"></i> <span>ITEM STATUS</span></a> </li>
        <li><a href="hold_item.php"><i class="icon icon-pause"></i> <span>Hold Item </span> <span class="label label-important"></span></a></li>
        <li><a href="remarks_so.php"><i class="icon icon-pause"></i> <span>SO Item Remarks </span> <span class="label label-important"></span></a></li>
    </ul>
</div>

<script src="js/jquery.min.js"></script>
<script src="js/jquery.ui.custom.js"></script>
<script src="js/bootstrap.min.js"></script>
<script>
    $(document).ready(function() {
        load_dr();
        load_deliver();
        checkIfSessionActive();
        countM();
        countOrdered();
        countcs();
        //countmdr();
        //countFd();
        //countTotalM();

        function load_dr() {
            $.ajax({
                type: 'post',
                url: 'process/countDR.php',
                success: function(data) {
                    if (data * 1 != 0) {
                        $('#fordr').html(data);
                    } else {
                        $('#fordr').html('')
                    }
                }
            })
        }

        function load_deliver() {
            $.ajax({
                type: 'post',
                url: 'process/countDelivere.php',
                success: function(data) {
                    if (data * 1 != 0) {
                        $('#forD').html(data);
                    } else {
                        $('#forD').html('')
                    }
                }
            })
        }

        function checkIfSessionActive() {
            $.ajax({
                type: 'post',
                url: 'process/check_session.php',
                success: function(data) {
                    if (data == 1) {
                        window.location = "../../user/logout.php";
                    }
                }
            })
        }

        function countM() {
            $.ajax({
                type: 'post',
                url: 'process/count_merchandising.php',
                success: function(data) {
                    if (data * 1 != 0) {
                        $('#merchandising').html(data);
                    } else {
                        $('#merchandising').html('')
                    }
                }
            })
        }

        function countOrdered() {
            $.ajax({
                type: 'post',
                url: 'process/busduct.php',
                data: {
                    process: 1
                },
                success: function(data) {
                    if (data * 1 != 0) {
                        $('#label_bd').html(data);
                    } else {
                        $('#label_bd').html('')
                    }
                }
            })
        }

        function countcs() {
            //var schedule = 0;
            var for_deliver = 0,for_schedule=0;
            var total = 0;

           
            $.ajax({
                type: 'post',
                url: 'process/countfd.php',
                dataType: "json",
                success: function(data1) {
                    for_deliver = parseInt(data1.fordeliver)
                    for_schedule = parseInt(data1.forschedule)
                    total = for_deliver+for_schedule;
                    if (for_deliver != 0) {
                        $('#fd').html(for_deliver);
                    } else {
                        $('#fd').html('')
                    }
                    if (for_schedule != 0) {
                        $('#ssc').html(for_schedule);
                    } else {
                        $('#ssc').html('')
                    }

                    if (total != 0) {
                        $('#totalm').html(total);
                    } else {
                        $('#totalm').html('')
                    }

                    
                   
                }
            })



        }

        function countmdr() {
            $.ajax({
                type: 'post',
                url: 'process/countmdr.php',
                data: {
                    process: 1
                },
                success: function(data) {
                    if (data * 1 != 0) {
                        $('#mdr').html(data);
                    } else {
                        $('#mdr').html('')
                    }
                }
            })
        }

      
        function countTotalM() {
            var total = 0;
            var ssc = $('#ssc').html() * 1;
            var fd = $('#fd').html() * 1;


            total = ssc + fd

            console.log(ssc)
            if (total * 1 != 0) {
                $('#totalm').html(total);
            } else {
                $('#totalm').html('')
            }
        }
    })
</script>