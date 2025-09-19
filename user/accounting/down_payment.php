<?php
  session_start();
  include("../../connection/connection.php");
	 if(isset($_SESSION['username'])&&$_SESSION['department']=="accounting"){

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Fujihaya</title>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="css/bootstrap.min.css" />
    <link rel="stylesheet" href="css/bootstrap-responsive.min.css" />
    <link rel="stylesheet" href="css/uniform.css" />
    <link rel="stylesheet" href="css/select2.css" />
    <link rel="stylesheet" href="css/matrix-style.css" />
    <link rel="stylesheet" href="css/matrix-media.css" />
    <link rel="stylesheet" href="css/datepicker.css" />
 <!--<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.min.css">
 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.all.min.js"></script>-->
    <link href="font-awesome/css/font-awesome.css" rel="stylesheet" />
 <!-- some new icons -->
        <link rel="stylesheet" href="../font/bootstrap-icons.min.css">

    <style>
    .table tbody tr:hover td,
    .table tbody tr:hover th {
        background-color: #eeeeea;
    }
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
    padding: 10px;/*para medyo malaki yun checkbox*/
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
  -webkit-transition: all 0.1s cubic-bezier(0.71, -0.46, 0.88, 0.6),opacity 0.1s;
  -o-transition: all 0.1s cubic-bezier(0.71, -0.46, 0.88, 0.6),opacity 0.1s;
  transition: all 0.1s cubic-bezier(0.71, -0.46, 0.88, 0.6),opacity 0.1s;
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
/*to center the checkbox*/
.center-checkbox {
  display: flex;
  justify-content: center;
}
</style>            
</head>

<body>

    <!--Header-part-->
    <div id="header">
        <h1></h1>
    </div>
    <!--close-Header-part-->
    <!--top-Header-menu-->
    <?php
	include("include/header.php");

?>
    <!--close-top-Header-menu-->

    <!--sidebar-menu-->
    <?php
	include("include/sidebar.php");

?>
    <!--sidebar-menu-->
    <!--main-container-part-->
    <div id="content">
        <!--breadcrumbs-->
        <div id="content-header">
            <?php include("include/home.php")?>
        </div>
                <div class="container-fluid">
            <div class="row-fluid">
                <div class="span6">
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Select Checkbox</h5>
                        </div>
                        <div class="widget-content">
                            <form action="" method="post" class="form-horizontal">
                                <div class="control-group">
                                    <label class="control-label">DOWNPAYMENT DATE</label>
                                    <div class="controls">
                                        <span class="add-on bg_lg"></span><input type="date" id="dp_date"
                                            data-date-format="yyyy-mm-dd" class="span7" />
                                    </div>
                                </div>
                                

                                 <div class="control-group">
                                    <label class="control-label">REMARKS</label>
                                    <div class="controls">
                                        <span class="add-on bg_lg"></span><input type="text" id="remark" class="span7" />
                                    </div>
                                </div>

<!--                                <input type="button" name="btn" id="btn" value="SELECT ALL">
                                <input type="button" name="btn_des" id="btn_des" value="DESELECT ALL"> -->
                            </form>
                             <input type="button" id="btn_dp" value="SUBMIT" class="btn btn-primary span12">
                        </div>
                    </div>
                </div>

<!--break//break//break// -->



            <div class="row-fluid">
  <div class="span12">
    <div class="widget-box">
      <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
        <ul class="nav nav-tabs">
          <li class="active"><a data-toggle="tab" href="#tab1">NEW</a></li>
          <li><a data-toggle="tab" href="#tab2">COMPLETED</a></li>
        </ul>
      </div>
      <!-- tab 1 -->
      <div class="widget-content tab-content">
        <div class="tab-pane active" id="tab1">
          <div class="table-responsive">
            <table class="table table-bordered table-striped" id="item_table">
        <thead>
            <tr>
                <th></th>
                <th>SO NUMBER</th>
                <th>ITEM NUMBER</th>
                <th>QTY</th>
                <th>UNIT PRICE</th>
                <th>TOTAL PRICE</th>
                <th>LCF</th>
                <th>PANEL DESCRIPTION</th>
            </tr>
        </thead>
       <tbody>
    <?php
        $sql = "SELECT * FROM item WHERE is_dp_received = 'no' AND item_type = 'm'  ORDER BY so_number ASC ";
        $result_select = mysqli_query($con,$sql);
        while($row = mysqli_fetch_assoc($result_select)) {
    ?>
        <tr data-so-number="<?php echo $row['so_number']; ?>">
            <td>
              <div class="center-checkbox">
                <input type="checkbox" id="itemid" name="itemid[]" class="ui-checkbox" style="" value='<?php echo $row['item_id'];?>' >
              </div>
            </td>
            <td><?php echo $row['so_number']; ?></td>
            <td><?php echo $row['item_number']; ?></td>
            <td><?php echo $row['qty']; ?></td>
            <td><?php echo number_format($row['unit_price'],2); ?></td>
            <td><?php echo number_format($row['qty']*$row['unit_price'],2) ?></td>
            <td><?php echo $row['lcf']; ?></td>
            <td><?php echo $row['panel_desc']; ?></td>
        </tr>
    <?php
        }
    ?>
</tbody>
    </table>
     <button type="button"  id="btn-check_1" title="CHECK ALL" data-toggle="tooltip"><span id="boot-icon" class="bi bi-check-square" ></span></button>
    <button type="button"  id="btn-uncheck_1" title="UNCHECK ALL" data-toggle="tooltip"><span class="bi bi-square"></span></button>

</div>
</div>


<!-- tab 2 -->

  <div class="tab-pane" id="tab2">
          <div class="table-responsive">
            <table class="table table-bordered table-striped" id="complete_table">
         
        <thead>
            <tr>
                <th></th>
                 <th>SO NUMBER</th>
                <th>ITEM NUMBER</th>
                <th>QTY</th>
                <th>UNIT PRICE</th>
                <th>TOTAL PRICE</th>
                <th>LCF</th>
                <th>PANEL DESCRIPTION</th>
                <th>DOWN PAYMENT DATE</th>
                <th>DATE UPLOADED</th>
            </tr>
        </thead>
       <tbody>
    <?php
        $sql = "SELECT * FROM item WHERE is_dp_received = 'yes' AND item_type = 'm' AND status = 'pending' ORDER BY so_number ASC ";
        $result_select = mysqli_query($con,$sql);
        while($row = mysqli_fetch_assoc($result_select)) {
    ?>
        <tr data-so-number="<?php echo $row['so_number']; ?>">
            <td>
            <div class="center-checkbox">
            <input type="checkbox" id="itemid" name="itemid[]" class="ui-checkbox" value='<?php echo $row['item_id']; ?>' >
            </div>
            </td>
            <td><?php echo $row['so_number']; ?></td>
            <td><?php echo $row['item_number']; ?></td>
            <td><?php echo $row['qty']; ?></td>
            <td><?php echo number_format($row['unit_price'],2); ?></td>
            <td><?php echo number_format($row['qty']*$row['unit_price'],2) ?></td>
            <td><?php echo $row['lcf']; ?></td>
            <td><?php echo $row['panel_desc']; ?></td>
            <td><?php echo $row['dp_date']; ?></td>
               <td><?php echo $row['dp_date_input']; ?></td>
        </tr>
    <?php
        }
    ?>
</tbody>
   </table>
        <button type="button"  id="btn-check_1" title="CHECK ALL" data-toggle="tooltip"><span id="boot-icon" class="bi bi-check-square" ></span></button>
        <button type="button"  id="btn-uncheck_1" title="UNCHECK ALL" data-toggle="tooltip"><span class="bi bi-square"></span></button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

</div>
<script type="text/javascript">
$(document).ready(function() {
  var table1 = $('#item_table').DataTable({
    "bJQueryUI": true,
    "sPaginationType": "full_numbers",
    "sDom": '<"<"l>t<"F"fp>'
  });

  var table2 = $('#complete_table').DataTable({
    "bJQueryUI": true,
    "sPaginationType": "full_numbers",
    "sDom": '<"<"l>t<"F"fp>'
  });

  $('#btn_dp').click(function() {
    var table1Checked = table1.$("input:checked").length > 0;
    var table2Checked = table2.$("input:checked").length > 0;

    if (table1Checked && table2Checked) {
     // alert("Please select checkboxes from only one table.");
         Swal.fire({
                     icon: 'warning',
                     title: '1 table only',
                     text: 'Please select checkboxes from only one table!',
                    })
      return;
    }

    var myCheckboxes = [];
    if (table1Checked) {
      table1.$("input:checked").each(function() {
        myCheckboxes.push({
          table: 'table1',
          item_id: $(this).val(),
          so_number: $(this).closest('tr').data('so-number'),
          item_num: $(this).closest('tr').children().eq(2).html()
        });
      });
    } else if (table2Checked) {
      table2.$("input:checked").each(function() {
        myCheckboxes.push({
          table: 'table2',
          item_id: $(this).val(),
          so_number: $(this).closest('tr').data('so-number'),
          item_num: $(this).closest('tr').children().eq(2).html()
        });
      });
    }
    //triggering event of the only new or complete table select 
    if (myCheckboxes.length == 0) {
     // alert("Please Select Checkbox");
     Swal.fire({
                     icon: 'warning',
                     title: 'Checkboxes is Empty',
                     text: 'Please Select A Checkbox for Downpayment!',
                })
      return;
    }

    var dp_date = $('#dp_date').val();
    var remark = $('#remark').val();

    if (dp_date == "" || dp_date == 0) {
      //alert("Please select downpayment date");
         Swal.fire({
                     icon: 'warning',
                     title: 'Date is Empty',
                     text: 'Please Select a Date for the Downpayment!',
                    })
      return;
    }

Swal.fire({
  title: 'Are you sure?',
  text: "You won't be able to revert this!",
  icon: 'warning',
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: 'Confirm',
   didClose: () => {
                        location.reload(true);
                    },
}).then((result) => {
  if (result.value) {
    $.ajax({
      type: "POST",
      url: "process_mer/mer_forDp.php",
      data: {
        myCheckboxes: myCheckboxes,
        dp_date: dp_date,
        remark: remark
      },
        success: function(response) {
          if (response === "1") {
           // alert("Success!");
             Swal.fire({
                      icon: 'success',
                      title: 'Successfully',
                      text: 'Data Save Successfully',
                    }).then(() => {
                      location.reload(true);
                    });
            //location.reload();
          } else {
            console.log(response);
          }
        },
        error: function(jqXHR, textStatus, errorThrown) {
          console.log(textStatus, errorThrown);
        }
    });
  }
})




  /*  var conf = confirm("Confirm ?");
    if (conf == true) {
      $.ajax({
        type: "POST",
        url: "process_mer/mer_forDp.php",
        data: {
          myCheckboxes: myCheckboxes,
          dp_date: dp_date,
          remark: remark
        },
        success: function(response) {
          if (response === "1") {
            alert("Success!");
            location.reload();
          } else {
            console.log(response);
          }
        },
        error: function(jqXHR, textStatus, errorThrown) {
          console.log(textStatus, errorThrown);
        }
      });
    } */ //if conf true

  });
});
</script>
<script>
    //all for checkbox only
$(document).ready(function(){
    $('#btn-check_1').click(function(){
        $('#tab1 #item_table input[type="checkbox"]').prop('checked', true); // Target checkboxes within the specific table
    });

    $('#btn-uncheck_1').click(function(){
        $('#tab1 #item_table input[type="checkbox"]').prop('checked', false); // Target checkboxes within the specific table
    });

       $('#btn-check_2').click(function(){
        $('#tab2 #mytable2 input[type="checkbox"]').prop('checked', true); // Target checkboxes within the specific table
    });

    $('#btn-uncheck_2').click(function(){
        $('#tab2 #mytable2 input[type="checkbox"]').prop('checked', false); // Target checkboxes within the specific table
    });
});
</script>




    <!--End-breadcrumbs-->
    <div class="row-fluid">
        <div id="footer" class="span12"><a href="#">Fujihaya Electric </a> </div>
    </div>
    <!--end-Footer-part-->
    <script src="js/jquery.min.js"></script>
    <script src="js/jquery.ui.custom.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.uniform.js"></script>
    <script src="js/select2.min.js"></script>
    <script src="js/jquery.dataTables.min.js"></script>
    <script src="js/matrix.js"></script>
    <!--<script src="js/matrix.tables.js"></script>-->
    <script src="js/bootstrap-datepicker.js"></script>


    <!--downloaded package ni swal too dawala -->
        <link rel="stylesheet" href="../sweetalert2/sweetalert2.min.css">
        <script src="../sweetalert2/sweetalert2.all.min.js"></script>
















    <?php
}else{
	  header("location:../index.php");
  }
?>
</body>
</html>