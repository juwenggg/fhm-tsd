<div id="sidebar"><a href="#" class="visible-phone"><i class="icon icon-home"></i> Dashboard</a>
    <ul>
        <?php
        if ($_SESSION['department'] == "admin") { ?>
            <li><a href="index.php"><i class="icon icon-home"></i> <span>Insert So</span></a> </li>
            <li><a href="archived.php"><i class="icon icon-folder-close"></i> <span>Archived SO</span></a> </li>
            <li><a href="manage_sonumber.php"><i class="icon icon-tag"></i> <span>Manage So Number</span></a> </li>
            <li><a href="manage_projectname.php"><i class="icon icon-tag"></i> <span>Manage Project Name</span></a> </li>
            <li><a href="manage_customer.php"><i class="icon icon-tag"></i> <span>Manage Customer Name</span></a> </li>
            <li><a href="cancel_item.php"><i class="icon icon-minus-sign"></i> <span>Cancel Item</span></a> </li>
            <li id="c_i"><a href="cancelled_list.php"><i class="icon icon-remove-circle"></i> <span>Cancelled
                        Item</span></a> </li>
            <li><a href="merchandising.php"><i class="icon icon-tasks"></i> <span>Merchandising</span></a> </li>
            <li><a href="busduct.php"><i class="icon icon-bolt"></i> <span>Busduct</span></a> </li>
            <li><a href="cad-accubend.php"><i class="icon icon-group"></i> <span>Cad to Accubend</span></a> </li>
            <li><a href="reportgeneration.php"><i class="icon icon-road"></i> <span>Report Generation</span></a> </li>
        <?php } ?>
        <?php if ($_SESSION['department'] == "cad") { ?>
            <li><a href="tsd.php"><i class="icon icon-upload"></i><span>UPLOAD DRAWING</span></a></li>
            <li><a href="viewCtrlnumber.php"><i class="icon icon-reorder"></i><span>LIST OF UPLOADED FILE</span></a></li>
            <li><a href="control_number.php"><i class="icon-info-sign"></i><span>LIST OF CONTROL NUMBER</span></a></li>
            <li><a href="disapprove_controlNumber.php"><i class="icon-thumbs-down"></i><span>DISAPPROVE CTRL #</span><span
                        id="disapprove" class="label label-important"></span></a></li>
            <li><a href="update_control_number.php"><i class="icon-pencil"></i><span>EDIT CONTROL NUMBER</span><span
                        id="disapprove" class="label label-important"></span></a></li>
        <?php } ?>
        <?php if ($_SESSION['department'] == "tsd") { ?>
            <li class="submenu"> <a href="#"><i class="icon icon-tasks"></i> <span>Merchandising</span> <span id="mer_over_all"
                        class="label label-important"></span></a>
                <ul>
                    <li><a href="boc_mer_upload.php">Upload BOC</a></li>
                    <li><a href="bom_mer_upload.php">Upload BOM</a></li>
                    <!--<li><a href="arc_boc_bom.php">Archive of BOC and BOM</a></li>-->
                    <!--wag muna tangalin too dalawa sa baba for future purpose eto magagamit too-->
                    <li><a href="tsd_mer_upload.php">luma Upload</a></li>
                    <li><a href="tsd_mer_download.php">luma Download</a></li>
                    <!--NEW FUTURE UPDATE TO APPLY -->
                    <li><a href="tsd_mer_pls.php">FILE'S UPLOAD</a></li>
                </ul>
            </li>
            <?php if ($_SESSION['role'] == "3") { ?>
            <li><a href="eic.php"><i class="icon icon-user"></i> <span>Engineer in Charge</span> <span id="eici"
                        class="label label-important"></span></a></li>
            <li><a href="product_ium.php"><i class="icon icon-tags"></i> <span>Set Product Line/ IUM</span> <span id="pline"
                        class="label label-important"></span></a></li>
            <!--<li><a href="boc.php"><i class="icon icon-circle-arrow-up"></i> <span>Upload BOC</span> <span id="boc"
                        class="label label-important"></span></a></li>
            <li><a href="bom.php"><i class="icon  icon-money"></i> <span>Upload BOM</span> <span id="bom"
                        class="label label-important"></span></a></li>-->
            <li><a href="addSection.php"><i class="icon icon-check-empty"></i> <span>Add Section</span> <span id="section"
                        class="label label-important"></span></a></li>
            <?php } ?>
            <!--<li><a href="addetive_deductive.php"><i class="icon icon-circle-arrow-up"></i> <span>BOC <b>+ / -</b></span>
                    <span id="" class="label label-important"></span></a></li>
            <li><a href="bom_addetive_deductive.php"><i class="icon icon-plus"></i> <span>BOM <b>+ / -</b></span> <span
                        id="" class="label label-important"></span></a></li>-->
            <li><a href="boc_uploaded.php"><i class="icon  icon-download-alt"></i> <span>Boc Uploaded </span><span id=""
                        class="label label-important"></span></a></li>
            <li><a href="bom_uploaded.php"><i class="icon  icon-download-alt"></i><span> Bom Uploaded </span><span id=""
                        class="label label-important"></span></a></li>
            <li><a href="approval_items.php"><i class="icon  icon-time"></i> <span>For Drawing List</span> <span id="ai"
                        class="label label-important"></span></a></li>
            <li><a href="listOfApproval.php"><i class="icon  icon-tasks"></i> <span>For Approval List</span> <span id="loa"
                        class="label label-important"></span></a></li>
            <li><a href="resubmission.php"><i class="icon  icon-tasks"></i> <span>Resubmission of Drawing</span> <span id="loa"
                        class="label label-important"></span></a></li>
            <li><a href="approvedItems.php"><i class="icon  icon-sitemap"></i> <span>Approved Item</span> <span
                        id="approved" class="label label-important"></span></a></li>
            <li><a href="disapprove_item.php"><i class="icon  icon-thumbs-down"></i> <span>Disapprove Item/s History</span>
                    <span class="label label-important"></span></a></li>
            <li><a href="reference_number.php"><i class="icon  icon-eye-open"></i> <span>Reference Number </span> <span
                        class="label label-important"></span></a></li>

            <!--<li><a href="mockup_approval.php"><i class="icon  icon-legal"></i> <span>Mock Up Approval</span> <span id="mua" class="label label-important"></span></a></li>
        <li><a href="approved_mockup.php"><i class="icon  icon-thumbs-up"></i> <span>Approved Mock Up </span> <span class="label label-important"></span></a></li>-->
        <?php } ?>
        <?php if ($_SESSION['department'] == "accubend") { ?>
            <li><a href="accuben.php"><i class="icon icon-home"></i> <span>Dashboard</span></a> </li>
        <?php } ?>
        <li><a href="hold_item.php"><i class="icon icon-pause"></i> <span>Hold Item </span> <span
                    class="label label-important"></span></a></li>
        <li><a href=""><i class="icon icon-pause"></i> <span>SO Item Remarks </span> <span
                    class="label label-important"></span></a></li>

        <!-- BOC Extract -->
        <!-- <?php if ($_SESSION['department'] == "tsd") { ?>
            <li class="submenu">
                <a href="#"><i class="icon icon-tasks"></i> <span>BOC Creation</span> <span id="mer_over_all" class="label label-important"></span></a>
                <ul>
                    <li><a href="boc_extract_page.php">Quotation Extraction</a></li>
                    <li><a href="boc_extract_reupload.php">BOC Re-upload</a></li> commented na
                    <li><a href="boc_extract_archive.php">BOC Archive</a></li> commented na
                    <li><a href="quotation_to_boc1.php">Generate BOC <span id="generate_boc_count" class="label label-important" style="margin-left: 5px; display: inline-block;"></span></a></li>
                    <?php if ($_SESSION['role'] == "3") { ?> it should be based on role_id but this is temporary commented na
                        <li><a href="assign_boc_items.php">Assign Items </a></li>
                    <?php } ?>
                    <?php if ($_SESSION['role'] == "2") { ?> it should be based on role_id but this is temporary commented na
                        <li><a href="assign_boc_items.php">Check Partial Items </a></li>
                    <?php } ?>
                    <?php if ($_SESSION['role'] == "1") { ?> it should be based on role_id but this is temporary commented na
                        <li><a href="assign_boc_items.php">Approve Partial Items </a></li>
                    <?php } ?>
                    <li><a href="boc_addendum.php">Addendum</a></li> commented na
                    <li><a href="boc_analytics.php">View Analytics</a></li>
                </ul>
            </li>
            <li>
                <a href="bom_creation.php"><i class="icon icon-tasks"></i> <span>BOM Creation</span> <span class="label label-important"></span></a>
            </li>
        <?php } ?> -->

        <!-- <?php if ($_SESSION['department'] == "tsd") { ?> -->
            <!-- <li class="submenu">
                <a href="#"><i class="icon icon-tasks"></i> <span>BOC Creation</span> <span id="mer_over_all" class="label label-important"></span></a>
                <ul> -->
                    <!-- <?php if ($_SESSION['role'] == "2") { ?> checker -->
                        <!-- <li><a href="check_partial_items.php">BOC for Approval <span id="for_checking_count" class="label label-important" style="margin-left: 5px; display: inline-block;"></span></a></a></li> -->
                        <!-- <li><a href="boc_analytics.php">View Analytics</a></li> -->
                    <!-- <?php } else if ($_SESSION['role'] == "1") { ?> approver -->
                        <!-- <li><a href="approve_partial_items.php">BOC for Approval <span id="for_approval_count" class="label label-important" style="margin-left: 5px; display: inline-block;"></span></a></a></li> -->
                        <!-- <li><a href="boc_analytics.php">View Analytics</a></li> -->
                    <!-- <?php } else { ?> creator -->
                        <!-- <li><a href="boc_extract_page.php">Quotation Extraction</a></li> -->
                        <!-- <li><a href="quotation_to_boc.php">Generate BOC <span id="generate_boc_count" class="label label-important" style="margin-left: 5px; display: inline-block;"></span></a></li> -->
                        <!-- <li><a href="boc_analytics.php">View Analytics</a></li> -->
                    <!-- <?php } ?> -->
                <!-- </ul> -->
            <!-- </li> -->
            <!-- <li> -->
                <!-- <a href="bom_creation.php"><i class="icon icon-tasks"></i> <span>BOM Creation</span> <span class="label label-important"></span></a> -->
            <!-- </li> -->
        <!-- <?php } ?> -->

        <?php if($_SESSION['department']=="tsd"){ ?>
        <li class="submenu"> 
            <a href="#"><i class="icon icon-tasks"></i> <span>BOC Creation</span> <span id="mer_over_all" class="label label-important"></span></a>
            <ul>
                <?php if ($_SESSION['role'] == "2") { ?>  <!-- checker -->
                    <li><a href="check_partial_items.php">BOC for Approval <span id="for_checking_count" class="label label-important" style="margin-left: 5px; display: inline-block;"></span></a></a></li>
                    <li><a href="boc_analytics.php">View Analytics</a></li>
                <?php } else if ($_SESSION['role'] == "1") { ?> <!-- approver -->
                    <li><a href="approve_partial_items.php">BOC for Approval <span id="for_approval_count" class="label label-important" style="margin-left: 5px; display: inline-block;"></span></a></a></li>
                    <li><a href="boc_analytics.php">View Analytics</a></li>
                <?php } else { ?> <!--creator-->
                    <li><a href="boc_extract_page.php">Quotation Extraction</a></li>
                    <li><a href="quotation_to_boc.php">Generate BOC <span id="generate_boc_count" class="label label-important" style="margin-left: 5px; display: inline-block;"></span></a></li>
                    <li><a href="boc_analytics.php">View Analytics</a></li>
                <?php } ?>
            </ul>
        </li> 
        <li> 
            <a href="bom_creation.php"><i class="icon icon-tasks"></i> <span>BOM Creation</span> <span class="label label-important"></span></a>
        </li>
        <?php } ?>

    </ul>
</div>

<script src="js/jquery.min.js"></script>
<script src="js/jquery.ui.custom.js"></script>
<script src="js/bootstrap.min.js"></script>
<script>
    $(document).ready(function() {
        //$('#eici').html('2');
        load_generate_boc_count();
        load_for_checking_count();
        load_for_approval_count();
        load_over_all_mer();
        load_boc();
        load_notif();
        load_approval();
        load_listapproval();
        load_listmockup();
        load_prod();
        load_section();
        load_disapprove();
        load_approved();
        checkIfSessionActive();

/*************  ✨ Windsurf Command 🌟  *************/
        $('.submenu').on('click', function() {
            // $(this).toggleClass('active');
            $(this).find('ul').stop().slideToggle(200);
            $(this).find('ul').toggle();
        });
/*******  ce8d50fa-949a-407f-9c18-9427163839da  *******/
    
        // Function to load the Generate BOC counter
        function load_generate_boc_count() {
            $.ajax({
                type: 'post', // Changed to post to match the PHP code
                url: 'process/count_missing_materials.php',
                dataType: 'text',
                success: function(data) {
                    if (data * 1 != 0) {
                        $('#generate_boc_count').html(data);
                    } else {
                        $('#generate_boc_count').html('');
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error loading BOC count:", error);
                }
            });
        }
    
        // Function to load the for checking counter
        function load_for_checking_count() {
            $.ajax({
                type: 'post', // Changed to post to match the PHP code
                url: 'tsd/counter/count_for_checking_comp.php',
                success: function(data) {
                    if (data * 1 != 0) {
                        $('#for_checking_count').html(data);
                    } else {
                        $('#for_checking_count').html('');
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error loading BOC count:", error);
                }
            });
        }
    
        // Function to load the for approval counter
        function load_for_approval_count() {
            $.ajax({
                type: 'post', // Changed to post to match the PHP code
                url: 'tsd/counter/count_for_approval_comp.php',
                success: function(data) {
                    if (data * 1 != 0) {
                        $('#for_approval_count').html(data);
                    } else {
                        $('#for_approval_count').html('');
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error loading BOC count:", error);
                }
            });
        }

        function load_notif() {
            /*setInterval(
			function loadpage(){
							
			}
		,2000)*/
            $.ajax({
                type: 'post',
                url: 'process/countEic.php',
                success: function(data) {
                    if (data * 1 != 0) {
                        $('#eici').html(data);
                    } else {
                        $('#eici').html('')
                    }
                }
            })
        }

        function load_over_all_mer() {
            /*setInterval(
                function loada() {
                   
                }, 2000)*/
            $.ajax({
                type: 'post',
                url: 'process_mer/mer_count_all.php',
                success: function(data) {
                    if (data * 1 != 0) {
                        $('#mer_over_all').html(data);
                    } else {
                        $('#mer_over_all').html('')
                    }
                }
            })
        }




        function load_approval() {
            /*setInterval(
                function loada() {
                   
                }, 2000)*/
            $.ajax({
                type: 'post',
                url: 'process/countFA.php',
                success: function(data) {
                    if (data * 1 != 0) {
                        $('#ai').html(data);
                    } else {
                        $('#ai').html('')
                    }
                }
            })
        }

        function load_listapproval() {
            /*setInterval(
                function loadList() {
                    
                }, 2000)*/
            $.ajax({
                type: 'post',
                url: 'process/countLOA.php',
                success: function(data) {
                    if (data * 1 != 0) {
                        $('#loa').html(data);
                    } else {
                        $('#loa').html('')
                    }
                }
            })
        }

        function load_listmockup() {
            /*setInterval(
                function loadM() {
                   
                }, 2000)*/
            $.ajax({
                type: 'post',
                url: 'process/countMUA.php',
                success: function(data) {
                    if (data * 1 != 0) {
                        $('#mua').html(data);
                    } else {
                        $('#mua').html('')
                    }
                }
            })
        }

        function load_prod() {
            /*setInterval(
                function loadP() {
                   
                }, 2000)*/
            $.ajax({
                type: 'post',
                url: 'process/countProd.php',
                success: function(data) {
                    if (data * 1 != 0) {
                        $('#pline').html(data);
                    } else {
                        $('#pline').html('')
                    }
                }
            })
        }

        function load_boc() {

            /*setInterval(
                function loadB() {
                    
                }, 2000)*/
            $.ajax({
                type: 'post',
                url: 'process/countBoc.php',
                success: function(data) {
                    if (data * 1 != 0) {
                        $('#boc').html(data);
                    } else {
                        $('#boc').html('')
                    }
                }
            })
        }
    })

    function load_section() {
        /*setInterval(
            function loadSection() {
               
            }, 2000)*/
        $.ajax({
            type: 'post',
            url: 'process/countSection.php',
            success: function(data) {
                if (data * 1 != 0) {
                    $('#section').html(data);
                } else {
                    $('#section').html('')
                }
            }
        })
    }

    function load_bom() {
        /*setInterval(
            function loadBom() {
                
            }, 2000)*/
        $.ajax({
            type: 'post',
            url: 'process/countBom.php',
            success: function(data) {
                if (data * 1 != 0) {
                    $('#bom').html(data);
                } else {
                    $('#bom').html('')
                }
            }
        })
    }

    function load_disapprove() {
        /*setInterval(
            function loadDisapprove() {
                
            }, 2000)*/
        $.ajax({
            type: 'post',
            url: 'process/countDisapprove.php',
            success: function(data) {
                if (data * 1 != 0) {
                    $('#disapprove').html(data);
                } else {
                    $('#disapprove').html('')
                }
            }
        })
    }

    function load_approved() {
        /*setInterval(
            function loadApproved() {
                
            }, 2000)*/
        $.ajax({
            type: 'post',
            url: 'process/countApproved.php',
            success: function(data) {
                if (data * 1 != 0) {
                    $('#approved').html(data);
                } else {
                    $('#approved').html('')
                }
            }
        })
    }

    function checkIfSessionActive() {
        /*setInterval(
            function loadIfActive() {
                
            }, 1000)*/
        $.ajax({
            type: 'post',
            url: 'process/check_session.php',
            success: function(data) {
                if (data == 1) {
                    window.location = "../user/logout.php";
                }
            }
        })
    }
</script>