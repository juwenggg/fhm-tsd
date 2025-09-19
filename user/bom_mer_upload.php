<?php
session_start();
include("../connection/connection.php");
if (isset($_SESSION['username']) && $_SESSION['department'] == "tsd") {
  include("include/cookie.php");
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
    <link href="font-awesome/css/font-awesome.css" rel="stylesheet" />
    <!--for swal -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.all.min.js"></script>
    <style>
      /*for the first submit button on the table in which is the  top right table*/
      .btn-sub-1 {
        --color: #248f24;
        --color2: #fff;
        padding: 0.6em 0.9em;
        background-color: transparent;
        border-radius: 6px;
        border: .3px solid var(--color);
        transition: .5s;
        position: relative;
        overflow: hidden;
        cursor: pointer;
        z-index: 1;
        font-weight: 600;
        font-size: 15px;
        letter-spacing: 4px;
        font-family: 'Montserrat', sans-serif !important;
        text-transform: uppercase;
        color: var(--color);
      }

      .btn-sub-1::after,
      .btn-sub-1::before {
        content: '';
        display: block;
        height: 100%;
        width: 100%;
        transform: skew(90deg) translate(-50%, -50%);
        position: absolute;
        inset: 50%;
        left: 25%;
        z-index: -1;
        transition: .5s ease-out;
        background-color: var(--color);
      }

      .btn-sub-1::before {
        top: -50%;
        left: -25%;
        transform: skew(90deg) rotate(180deg) translate(-50%, -50%);
      }

      .btn-sub-1:hover::before {
        transform: skew(45deg) rotate(180deg) translate(-50%, -50%);
      }

      .btn-sub-1:hover::after {
        transform: skew(45deg) translate(-50%, -50%);
      }

      .btn-sub-1:hover {
        color: var(--color2);
      }

      .btn-sub-1:active {
        filter: brightness(.7);
        transform: scale(.98);
      }
    </style>
    <style type="text/css">
      /*design the list of name for the uploads */
      .list_name {
        text-decoration: none;
        list-style-type: none;
        color: green;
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
    <div id="content">
      <div id="content-header">
        <?php include("include/home.php") ?>
      </div>
      <div class="container-fluid">
        <h5>List for BOM</h5>
        <div class="row-fluid">
          <div class="span5">
            <div class="widget-box">

              <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                <h5>List Of Sales Order</h5>

              </div>
              <div class="widget-content">
                <form action="" method="post" class="form-horizontal">
                  <div class="control-group">
                    <label class="control-label">SELECT SO NUMBER :</label>

                    <div class="controls">
                      <select name="so_number" id="so_number" class="span10">
                        <option value="">----------------------------------</option>

                        <?php
                        $sql_getSo = "SELECT i.so_number FROM item i LEFT JOIN so_number s ON i.so_number = s.so_number WHERE i.is_bomUpload = 'no' AND s.status = 'pending' AND i.`status` = 'pending' AND i.item_type = 'm' GROUP BY i.so_number";
                        $result = mysqli_query($con, $sql_getSo);
                        if (mysqli_num_rows($result) > 0) {
                          while ($row = mysqli_fetch_assoc($result)) {
                            $_SESSION['so_num'] = $row['so_number'];
                        ?>
                            <option value="<?php echo $_SESSION['so_num']; ?>"><?php echo $row['so_number']; ?></option>
                        <?php
                          }
                        }
                        ?>
                      </select>
                    </div>
                  </div>
                  <div class="control-group">
                    <label class="control-label">PROJECT NAME</label>
                    <div class="controls">
                      <span class="add-on bg_lg"></span><input type="text" id="project_name" class="span10" name="project_name" readonly />
                    </div>
                  </div>
                  <div class="control-group">
                    <label class="control-label">CUSTOMER NAME</label>
                    <div class="controls">
                      <span class="add-on bg_lg"></span><input type="text" id="cust_name" class="span10" name="cust_name" readonly />
                    </div>
                  </div>

                  <div class="form-actions">
                    <button type="button" id="btn_submit" name="btn_submit" class="btn btn-success btn-sub-1" disabled>SUBMIT</button>
                  </div>
                  <p id="errorlogs"></p>
                </form>
              </div>
            </div>
          </div>
          <div class="span5">
            <div class="widget-box">

              <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                <h5>EDIT BOM UPLOADED</h5>

              </div>
              <div class="widget-content">
                <form action="" method="post" class="form-horizontal">
                  <div class="control-group">
                    <label class="control-label">SELECT SO NUMBER :</label>
                    <div class="controls">
                      <select name="so_number" id="so_number_edit" class="span10">
                        <option value="">----------------------------------</option>

                        <?php
                        $sql_getSo = "Select i.so_number from item i LEFT JOIN so_number s ON i.so_number = s.so_number WHERE i.is_bomUpload = 'yes' and s.status = 'pending' GROUP BY i.so_number";
                        $result = mysqli_query($con, $sql_getSo);
                        if (mysqli_num_rows($result) > 0) {
                          while ($row = mysqli_fetch_assoc($result)) {
                            $_SESSION['so_num'] = $row['so_number'];
                        ?>
                            <option value="<?php echo $_SESSION['so_num']; ?>"><?php echo $row['so_number']; ?></option>
                        <?php
                          }
                        }
                        ?>
                      </select>
                    </div>
                  </div>
                  <div class="control-group">
                    <label class="control-label">PROJECT NAME</label>
                    <div class="controls">
                      <span class="add-on bg_lg"></span><input type="text" class="span10" id="project_name_edit" readonly />
                    </div>
                  </div>
                  <div class="control-group">
                    <label class="control-label">CUSTOMER NAME</label>
                    <div class="controls">
                      <span class="add-on bg_lg"></span><input type="text" class="span10" id="cust_name_edit" readonly />
                    </div>
                  </div>


                  <div class="control-group">
                    <label class="control-label">SELECT FILE</label>
                    <div class="controls">
                      <span class="add-on bg_lg"></span>
                      <input type="file" id="pdf_file_edit" name="pdf_file_edit[]" multiple>

                    </div>
                  </div>
                  <div class="form-actions">
                    <button type="button" id="btn_update" title="This is both insert of file and the update of the file(same name of files will be overwritten)" data-toggle="tooltip" data-placement="bottom" class="btn btn-info">RE-SUBMIT BOM FILE</button>

                  </div>
                  <script type="text/javascript">
                    $(document).ready(function() {
                      $('[data-toggle="tooltip"]').tooltip();
                    });
                  </script>

                  <p id="errorlogs"></p>
                </form>


              </div>
            </div>
          </div>

          <div class="span2">
            <div class="widget-box">

              <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                <h5>FILE compilation</h5>

              </div>
              <div class="widget-content">

                <table class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>files contain</th>

                    </tr>
                  </thead>

                  <tbody id="merge_results">
                    <tr>

                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>


          <!--
  <div class="span4">
        <div class="widget-box">
        
          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
            <h5>FILE compilation</h5>
                
          </div>
          <div class="widget-content">
        


        </div>
      </div>
    </div>

-->

          <!--last div for laver  -->
        </div>





        <!-- try the pagination later -->
        <div class="row-fluid">
          <div class="span12">
            <div class="widget-box">
              <div class="widget-title"> <span class="icon"> <i class="icon-th"></i> </span>
                <h5>Merchandising List</h5>
              </div>
              <div class="widget-content nopadding">
                <table class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th></th>
                      <th>ITEM NUMBER</th>
                      <th>QUANTITY</th>
                      <th>CATEGORY</th>
                      <th>SECTION</th>
                      <th>LCF</th>
                      <th>IUM</th>
                      <th>PANEL DESCRIPTION</th>
                      <th>PRODUCT LINE</th>
                      <th>DATE SUBMITTED</th>
                      <th>VIEW FILE</th>
                    </tr>
                  </thead>

                  <tbody id="results">
                    <tr>

                    </tr>
                  </tbody>

              </div>
              </table>


            </div>



            <table>
              <tr>
                <td></td>
                <td id="pdf">Upload PDF Files<br>
                  <input type="file" id="pdf_file" name="pdf_files[]" multiple>
                  <div class="list_name" id="file_list"></div>
                </td>
              </tr>
            </table>


          </div>
          <input type="hidden" id="user" value="<?php echo $_SESSION['id']; ?>">
          <input type="button" name="btn_sub" id="btn_sub" class="btn btn-primary btn-core" value="SUBMIT">
          <!--<input type="button" name="btn" id="btn" value="SELECT ALL">      <i class="icon-check"></i> 
<input type="button" name="btn_des" id="btn_des" value="DESELECT ALL">-->

          <!--<div class="btn-group" role="group" aria-label="Checkbox actions"></div>-->
          <button type="button" class="btn btn-primary btn-dsn" id="btn-check" title="CHECK ALL" data-toggle="tooltip"> <i class="icon-check"></i></button>
          <button type="button" class="btn btn-primary btn-dsn" id="btn-uncheck" title="UNCHECK ALL" data-toggle="tooltip"> <i class="icon-check-empty"></i></button>

          <button type="button" style="background-color:red;" class="btn btn-primary" id="btn_delete" title="Delete" data-toggle="tooltip"><i class="icon-trash"></i></button>
          <script type="text/javascript">
            $(document).ready(function() {
              $('#btn_delete').click(function() {
                // Show a confirmation dialog
                Swal.fire({
                  title: 'Are you sure?',
                  text: 'Deleting selected items will remove them in the table and also the files they contain',
                  icon: 'warning',
                  showCancelButton: true,
                  confirmButtonText: 'Yes, delete them',
                  cancelButtonText: 'No, cancel',
                  input: 'textarea', //this is equavalent to a <textarea> tag also can be use as <input> -> put text
                  inputPlaceholder: 'Enter reason for deletion',
                  inputValidator: (value) => {
                    if (!value) {
                      return 'You need to enter a reason to delete this!'
                    }
                  }
                }).then((result) => {
                  if (result.isConfirmed) {
                    var sonum_edit = $("#so_number_edit").val();
                    var user = $('#user').val();
                    var myCheckboxes = new Array();
                    $("input:checked").each(function() {
                      myCheckboxes.push($(this).val());
                    });
                    console.log(sonum_edit);
                    console.log(user);
                    console.log(myCheckboxes);
                    if (myCheckboxes.length == 0) {
                      Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Please select at least one checkbox!'
                      });
                    } else {
                      var formData = new FormData();
                      formData.append('user', user);
                      formData.append('sonum', sonum_edit); // Use sonum_edit instead of sonum
                      // Append each item_number separately to the formData object
                      for (var i = 0; i < myCheckboxes.length; i++) {
                        formData.append('myCheckboxes[]', myCheckboxes[i]);
                      }
                      // Append the reason for deletion to the formData object
                      formData.append('reason', result.value); //reason is the var like this -> var reason and its  result. value if from swal
                      $.ajax({
                        url: 'process_mer/bom_delete_all.php',
                        type: "POST",
                        cache: false,
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(data) {
                          if (data.charAt(0) == 1) {
                            alert('Successfully Submitted!');
                            location.reload(true);
                            $("#so_number_edit").change(); // Use so_number_edit instead of so_number
                          } else {
                            alert(data);
                          }
                          $("input:checked").closest('tr').remove();
                        },
                        beforeSend: function() {
                          $('#btn_delete').attr('disabled', 'disabled');
                          $('#btn_delete').val("Loading.....");
                        }
                      });
                    }
                  }
                });
              });
            });
          </script>
          <script>
            $(function() {
              $('[data-toggle="tooltip"]').tooltip()
            })
          </script>
          <style>
            .btn-core {
              margin-left: 10px;
              margin-right: 10px;
              border-radius: 5px;
            }

            .btn-dsn,
            .btn-dsn:hover {
              margin-left: 10px;
              margin-right: 10px;
              border-radius: 5px !important;
            }
          </style>
          <!--modal-->
          <!---modal-->
        </div>
      </div>
    </div>
    </div>
    <!--end-main-container-part-->
    <!--Footer-part-->
    <div class="row-fluid">
      <div id="footer" class="span12"><a href="#">Fujihaya Electric</a></div>
    </div>

    <!--end-Footer-part-->

    <script src="js/jquery.min.js"></script>
    <script src="js/jquery.ui.custom.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.uniform.js"></script>
    <script src="js/select2.min.js"></script>
    <script src="js/jquery.dataTables.min.js"></script>
    <script src="js/matrix.js"></script>
    <script src="js/matrix.tables.js"></script>

    <script>
      /*  $(document).ready(function(){
    
    $('#btn').click(function(){
      $('input:checkbox').attr('checked','checked');
    })
    $('#btn_des').click(function(){
      $('input:checkbox').removeAttr('checked','checked');
    }) */
      $(document).ready(function() {

        $('#btn-check').click(function() {
          $('input:checkbox').prop('checked', true);
        })
        $('#btn-uncheck').click(function() {
          $('input:checkbox').prop('checked', false);
        })

        //eto yun sa upload pdf
        $('#btn_sub').click(function() {
          var user = $('#user').val();
          var sonum = $("#so_number").val();
          var pdf_files = $('#pdf_file')[0].files;
          var myCheckboxes = new Array();
          $("input:checked").each(function() {
            myCheckboxes.push($(this).val());
          });

          if (pdf_files.length == 0) {
            Swal.fire({
              icon: 'error',
              title: 'Error',
              text: 'File should not be empty!',
            })
          } else if (myCheckboxes.length == 0) {
            Swal.fire({
              icon: 'error',
              title: 'Error',
              text: 'Please select at least one checkbox!',
            })
          } else {
            var formData = new FormData();
            for (var i = 0; i < pdf_files.length; i++) {
              formData.append('pdf_files[]', pdf_files[i]);
            }
            formData.append('user', user);
            formData.append('sonum', sonum);
            // Append each item_number separately to the formData object
            for (var i = 0; i < myCheckboxes.length; i++) {
              formData.append('myCheckboxes[]', myCheckboxes[i]);
            }
            //upload or submit button here
            $.ajax({
              url: 'process_mer/uploadBom.php',
              type: "POST",
              cache: false,
              data: formData,
              processData: false,
              contentType: false,
              success: function(data) {
                if (data.charAt(0) == 1) {
                  alert('Successfully Submitted!');
                  //   location.reload(true);
                  $("#so_number").change();
                  $("input:checked").closest('tr').remove();
                } else {
                  alert(data);
                  //location.reload();
                }
                //$("input:checked").closest('tr').remove();
              },
              beforeSend: function() {
                //$('#btn_sub').attr('disabled', 'disabled');
                //  $('#btn_sub').val("Loading.....");
              }
            });
          }
        });
        //for the dynamic change or popullate the data
        $("#so_number").change(function() {
          sonum = $("#so_number").val();
          $('#btn_sub').removeAttr('disabled', 'disabled');
          $('#btn_submit').removeAttr('disabled', 'disabled');
          $('#btn_update').attr('disabled', 'disabled');
          $('#results').html("");



          $.ajax({
            type: "POST",
            url: "process_mer/selectProject.php",
            data: {
              sonum: sonum
            },
            dataType: "json",
            success: function(data) {
              $('#project_name').val(data.project);
              $('#cust_name').val(data.customer);
            }
          })

        })

        //x//x//x//x//x//x//x//x//
        //eto yun table na makikita once na nag submit nan so number yun dynamic sa baba
        //eto ang mga data na nasa tsd table
        //once nag submit eto lilitaw
        $('#btn_submit').click(function() {
          sonum = $("#so_number").val();
          //eto if na too pang tangal nan disable nun galing sa update na re-submit bom file
          if ($('#btn_sub').is(':disabled')) {
            $('#btn_sub').removeAttr('disabled');
          }
          $.ajax({
            type: "POST",
            url: "process_mer/itemForBom.php",
            data: {
              sonum: sonum
            },
            success: function(data) {
              if (data) {
                $('#results').html(data);
              } else {
                alert("No Pending!");
              }
            }
          })
        })

        $("#so_number_edit").change(function() {
          sonum = $("#so_number_edit").val();
          $('#btn_sub').attr('disabled', 'disabled');
          $('#btn_update').removeAttr('disabled', 'disabled');
          $.ajax({
            type: "POST",
            url: "process_mer/selectProject.php",
            data: {
              sonum: sonum
            },
            dataType: "json",
            success: function(data) {
              $('#project_name_edit').val(data.project);
              $('#cust_name_edit').val(data.customer);
            }
          })
        })
        //eto yun dynamic table nan sa update sa baba yun meron
        $("#so_number_edit").change(function() {
          var so_number = $("#so_number_edit").val();
          $('#btn_sub').attr('disabled', 'disabled');
          $('#btn_update').removeAttr('disabled', 'disabled');
          $('#results').html("")
          $.ajax({
            type: "POST",
            url: "mer_bom_tbl.php",
            data: {
              so_number: so_number
            },
            success: function(data) {
              if (data == 0) {} else {
                $('#results').html("");
                $('#results').append(data);
              }

            }
          })

        })
        //x//x//x//x//x//x//x//x//



        //o//o//o//o//o//o//o//
        $("#so_number_edit").change(function() {
          sonum = $("#so_number_edit").val();
          $('#btn_sub').attr('disabled', 'disabled');
          $('#btn_update').removeAttr('disabled', 'disabled');
          $.ajax({
            type: "POST",
            url: "process_mer/selectProject.php",
            data: {
              sonum: sonum
            },
            dataType: "json",
            success: function(data) {
              $('#project_name_edit').val(data.project);
              $('#cust_name_edit').val(data.customer);
            }
          })
        })
        //eto yun dynamic table nan sa update sa baba yun meron
        $("#so_number_edit").change(function() {
          var so_number = $("#so_number_edit").val();
          $('#btn_sub').attr('disabled', 'disabled');
          $('#btn_update').removeAttr('disabled', 'disabled');
          $('#merge_results').html("")
          $.ajax({
            type: "POST",
            url: "mer_bom_tbl_file.php",
            data: {
              so_number: so_number
            },
            success: function(data) {
              if (data == 0) {} else {
                $('#merge_results').html("");
                $('#merge_results').append(data);
              }

            }
          })

        })



        //o//o//o//o//o//
        //eto naman yun sa edit or update nun sa table
        $('#btn_update').click(function(e) {
          e.preventDefault();
          var formData = new FormData();
          var so_number_edit = $('#so_number_edit').val();
          var myCheckboxes = new Array();
          if (so_number_edit == "") {
            Swal.fire({
              icon: 'error',
              title: 'Error',
              text: 'Please select so number!'
            })
            return;
          }
          var files = $('#pdf_file_edit')[0].files;
          if (files.length > 0 && (files[0].type != 'application/pdf' && files[0].type != 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' && files[0].type != 'application/vnd.ms-excel')) {
            Swal.fire({
              icon: 'error',
              title: 'Error',
              text: 'Invalid file, only Excel and PDF is allowed'
            })
            return;
          }
          $("input:checked").each(function() {
            myCheckboxes.push($(this).val());
          });
          if (myCheckboxes.length == 0) {
            Swal.fire({
              icon: 'error',
              title: 'Error',
              text: 'Please select item!'
            })
            return;
          }
          var con = confirm("Continue ?");
          if (con == true) {
            var filenames = [];
            for (var i = 0; i < files.length; i++) {
              filenames.push(files[i].name);
            }
            // console.log(filenames);
            // make an AJAX request to check_file.php 
            //first one send it
            $.get('process_mer/chk_file_bom.php', {
              filename: filenames[0],
              so_number_edit: so_number_edit,
              myCheckboxes: myCheckboxes
            }, function(response) {
              if (response === "file exists") {
                if (confirm("The filename already exists, the file will overwritten, Warning it will take a global affect all of the file that it contain will be replace?")) {
                  for (var i = 0; i < files.length; i++) {
                    formData.append('file_edit[]', files[i]);
                  }
                  formData.append('so_number_edit', so_number_edit);
                  formData.append('myCheckboxes', myCheckboxes);
                  formData.append('overwrite', 'true');
                  $.ajax({
                    url: 'process_mer/update_bom.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(data) {
                      if (data.charAt(0) == 1) {
                        alert('Successfully Submitted!');
                      } else {
                        alert(data);
                      }
                    }
                  });
                }
              } else {
                //this one get and compare it not sure how this code works yet but it works
                for (var i = 0; i < files.length; i++) {
                  formData.append('file_edit[]', files[i]);
                }

                $.get('process_mer/chk_file_bom.php', {
                  filename: filenames[0],
                  existing: response,
                  so_number_edit: so_number_edit,
                  myCheckboxes: myCheckboxes
                }, function(checkResponse) {
                  if (checkResponse === "file exists") {
                    formData.append('overwrite', 'true');
                    $.ajax({
                      url: 'process_mer/update_bom.php',
                      type: 'POST',
                      data: formData,
                      processData: false,
                      contentType: false,
                      success: function(data) {
                        if (data.charAt(0) == 1) {
                          alert('Successfully Submitted!');
                        } else {
                          alert(data);
                        }
                      }
                    });
                  } else {
                    if (confirm("This file will be added in this item number? press ok to continue")) {
                      var formData = new FormData();
                      // Append the formData variable to the FormData object
                      for (var i = 0; i < files.length; i++) {
                        formData.append('file_edit[]', files[i]);
                      }
                      formData.append('myCheckboxes', myCheckboxes);
                      formData.append('so_number_edit', so_number_edit);
                      $.ajax({
                        url: 'process_mer/update_bom.php',
                        type: 'POST',
                        data: formData, // Pass the formData object directly
                        processData: false,
                        contentType: false,
                        success: function(data) {
                          if (data.charAt(0) == 1) {
                            alert('Successfully Submitted!');
                          } else {
                            console.log(data);
                            //   alert("Test message received: " + data.testMessage);
                          }
                        }
                      });
                    }
                  }
                  //temporary done
                });


              }
            });
          }

          /*  
  var con = confirm("Continue ?");
    var firstcon = "file aleardy exist it will be overwritten" ;
    var secon = "this file will be inserted";
    if (con == true) {
        for (var i = 0; i < files.length; i++) {
            formData.append('file_edit[]', files[i]);
        }
        formData.append('so_number_edit', so_number_edit);
        formData.append('myCheckboxes', myCheckboxes);
           
        $.ajax({
            url: 'process_mer/update_bom.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(data) {
                if (data.charAt(0) == 1) {
                    alert('Successfully Submitted!');
                } else {
                    alert(data);
                }
            }
        });
    }
*/

          //
        });
      })
      //    console.log(files);
      //    console.log(myCheckboxes);
      //    console.log(so_number_edit);
    </script>
    <script type="text/javascript">
      //for viewing the name of the files that are uploaded in the file
      var pdfFileInput = document.getElementById('pdf_file');
      pdfFileInput.addEventListener('change', displayFilenames);

      function displayFilenames() {
        var fileList = document.getElementById('file_list');
        fileList.innerHTML = '';
        var pdfFiles = document.getElementById('pdf_file').files;
        for (var i = 0; i < pdfFiles.length; i++) {
          var li = document.createElement('li');
          li.textContent = pdfFiles[i].name;
          fileList.appendChild(li);
        }
      }
    </script>
  <?php
} else {
  header("location:../index.php");
}
  ?>

  </body>

  </html>