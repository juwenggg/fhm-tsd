<div id="sidebar"><a href="#" class="visible-phone"><i class="icon icon-home"></i> Dashboard</a>
    <ul>
        <li><a href="index.php"><i class="icon icon-hand-right"></i> <span>ACCEPT BOC </span><span id="boc" class="label label-important"></span></a> </li>
        <li><a href="accept_bom.php"><i class="icon icon-hand-right"></i> <span>ACCEPT BOM </span><span id="bom" class="label label-important"></span></a> </li>
        <li class="submenu"> <a href="#"><i class="icon icon-list"></i> <span>MERCHANDISING</span><span id="MPPIC1" class="label label-important"></span></a>
            <ul>
                <!--<li><a href="merchandising.php">ACCEPT BOC/BOM <span id="abb" class="label label-important"></span></a>
                </li>
                <li id="li_mdsgcm"><a href="mdsg_createmo.php">CREATE MO <span id="cm" class="label label-important"></span></a></li>
                <li id="li_mdsgcm"><a href="merchandising_mo.php">STOCK OVERVIEW<span id="cs" class="label label-important"></span></a></li>
                <li id="li_mdsgcm"><a href="add_po.php">PURCHASE ORDER <span class="label label-important"></span></a>
                </li>
                <li id="li_mdsgcm"><a href="mis.php">ISSUANCE <span id="mis" class="label label-important"></span></a>
                </li>
                <li id="li_mdsgcm"><a href="mislist.php">UPDATE MIS</a></li>-->
                <!--<li id="li_mdsgcm"><a href="defective.php">DEFECTIVE REPORT <span id="defective" class="label label-important"></span></a></li>-->

                <li id="li_mdsgcm"><a href="mer_new.php">MERCHANDISING PO <!--<span id="cm"
                            class="label label-important"></span>--> <span id="MPPIC" class="label label-important"></span></a></li>
                <li id="li_mdsgcm"><a href="mer_issue.php">WITH ISSUE <span id="PI_ISSUE" class="label label-important"></span></a></li>
                <!--merchandising of ppic -->
            </ul>
        </li>
        <li><a href="create_mo.php"><i class="icon icon-tasks"></i> <span>CREATE MO</span><span id="mo" class="label label-important"></span></a> </li>
        <li id="uploadmo"><a href="upload_mo.php"><i class="icon icon-upload-alt"></i> <span>UPLOAD MO</span><span id="mo" class="label label-important"></span></a> </li>
        <li id="uploadpo"><a href="upload_po.php"><i class="icon icon-upload-alt"></i> <span>UPLOAD PO</span><span id="mo" class="label label-important"></span></a> </li>
        <li><a href="mo_number.php"><i class="icon icon-flag"></i> <span>MO NUMBER LIST</span><span id="" class="label label-important"></span></a> </li>
        <li><a href="addetive_deductive.php"><i class="icon  icon-download-alt"></i> <span>BOC <B>+ / -</B></span><span id="addDec" class="label label-important"></span></a> </li>
        <li><a href="bom_addetive_deductive.php"><i class="icon  icon-download-alt"></i> <span>BOM <B>+ /
                        -</B></span><span id="BomaddDec" class="label label-important"></span></a> </li>
        <li><a href="boc_uploaded.php"><i class="icon  icon-download-alt"></i> <span>BOC UPLOADED</span><span id="mo" class="label label-important"></span></a> </li>
        <li><a href="bom_uploaded.php"><i class="icon  icon-download-alt"></i> <span>BOM UPLOADED</span><span class="label label-important"></span></a> </li>
        <li><a href="po_list.php"><i class="icon  icon-download-alt"></i> <span>PO LIST</span><span class="label label-important"></span></a> </li>
        <li><a href="etac.php"><i class="icon  icon-calendar"></i> <span>ETAC</span></a> </li>
        <li><a href="remarks_so.php"><i class="icon icon-pause"></i> <span>SO ITEM REMARKS </span> <span class="label label-important"></span></a></li>
        <!--<li><a href="addComponent.php"><i class="icon icon-plus-sign"></i> <span>ADD COMPONENT</span><span id="mo" class="label label-important"></span></a> </li>-->
    </ul>
</div>

<script src="js/jquery.min.js"></script>
<script src="js/jquery.ui.custom.js"></script>
<script src="js/bootstrap.min.js"></script>
<script>
    $(document).ready(function() {
        load_Boc();
        load_mer_ppic(); // for count of merchandise of new ppic data
        load_mer_issue();//from QA the issue
        load_mer_plus();// mer_ppic + mer_issue
        load_bom()
        load_mo();
        load_addDec();
        load_bomAddDeduct();
        checkIfSessionActive();
        load_cs();
        load_cm();
        load_abb();
        load_mis();
        countTotalM();
        load_defective();


 
        function load_Boc() {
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

        function load_mer_ppic() { //for the ppic merchandising
            $.ajax({
                type: 'post',
                url: 'process_mer/mer_count_ppic.php',
                success: function(data) {
                    if (data * 1 != 0) {
                        $('#MPPIC').html(data);
                    } else {
                        $('#MPPIC').html('')
                    }
                }
            })
        }


        function load_mer_issue() { //from QA the issue list
            $.ajax({
                type: 'post',
                url: 'process_mer/mer_count_issue.php',
                success: function(data) {
                    if (data * 1 != 0) {
                        $('#PI_ISSUE').html(data);
                    } else {
                        $('#PI_ISSUE').html('')
                    }
                }
            })
        }


       function load_mer_plus() { //from QA the issue list
            $.ajax({
                type: 'post',
                url: 'process_mer/mer_count_all.php',
                success: function(data) {
                    if (data * 1 != 0) {
                        $('#MPPIC1').html(data);
                    } else {
                        $('#MPPIC1').html('')
                    }
                }
            })
        }

        function load_mo() {
            $.ajax({
                type: 'post',
                url: 'process/countMo.php',
                success: function(data) {
                    if (data * 1 != 0) {
                        $('#mo').html(data);
                    } else {
                        $('#mo').html('')
                    }
                }
            })
        }

        function load_addDec() {
            $.ajax({
                type: 'post',
                url: 'process/countAddDec.php',
                success: function(data) {
                    if (data * 1 != 0) {
                        $('#addDec').html(data);
                    } else {
                        $('#addDec').html('')
                    }
                }
            })
        }

        function load_bom() {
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

        function load_bomAddDeduct() {
            $.ajax({
                type: 'post',
                url: 'process/countBomAddDec.php',
                success: function(data) {
                    if (data * 1 != 0) {
                        $('#BomaddDec').html(data);
                    } else {
                        $('#BomaddDec').html('')
                    }
                }
            })
        }

        function load_cs() {
            $.ajax({
                type: 'post',
                url: 'process/countcs.php',
                success: function(data) {
                    if (data * 1 != 0) {
                        $('#cs').html(data);
                    } else {
                        $('#cs').html('')
                    }
                }
            })
        }

        function load_cm() {
            $.ajax({
                type: 'post',
                url: 'process/countcm.php',
                success: function(data) {
                    if (data * 1 != 0) {
                        $('#cm').html(data);
                    } else {
                        $('#cm').html('')
                    }
                }
            })
        }

        function load_abb() {
            $.ajax({
                type: 'post',
                url: 'process/countabb.php',
                success: function(data) {
                    if (data * 1 != 0) {
                        $('#abb').html(data);
                    } else {
                        $('#abb').html('')
                    }
                }
            })
        }

        function load_mis() {
            $.ajax({
                type: 'post',
                url: 'process/countmis.php',
                success: function(data) {
                    if (data * 1 != 0) {
                        $('#mis').html(data);
                    } else {
                        $('#mis').html('')
                    }
                }
            })
        }

        function countTotalM() {
            var abb = $('#abb').html() * 1;
            var cm = $('#cm').html() * 1;
            var cs = $('#cs').html() * 1;
            var mis = $('#mis').html() * 1;
            var defective = $('#defective').html() * 1;

            total = abb + cm + cs + mis + defective;
            if (total * 1 != 0) {
                $('#totalm').html(total);
            } else {
                $('#totalm').html('')
            }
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

        function load_defective() {
            $.ajax({
                type: 'post',
                url: 'process/count_defective.php',
                success: function(data) {
                    if (data * 1 != 0) {
                        $('#defective').html(data);
                    } else {
                        $('#defective').html('')
                    }
                }
            })
        }
    })
</script>