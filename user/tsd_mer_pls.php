<?php
session_start();
require 'phpspreadsheet/autoload.php'; //vendor/autoload.php the library for getting the files data
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;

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
      /*style for the scroll only*/
      .scroll-container {
        width: 100%;
        height: 330px;
        /* Set the height of the scrolling container */
        overflow-y: auto;
      }

      .th-fix {
        position: sticky;
        top: 0;
        /* Add this line to fix the position of the row to the top */
      }

      /*style for the excel preview only*/
      .excel-container {
        overflow-x: auto;
        width: 100%;
        /*max-width: 1000px;*/
        max-height: 330px;
        /* margin: 0 auto; 
    padding: 20px; */
        border: 1px solid #ccc;
        border-radius: 5px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
      }

      .excel-container table {
        width: 100%;
        border-collapse: collapse;
        border-spacing: 0;
      }

      .excel-container th,
      .excel-container td {
        border: 1px solid #ccc;
        padding: 5px;
        text-align: left;
        vertical-align: top;
      }

      .excel-container th {
        background-color: #f2f2f2;
        font-weight: bold;
      }

      .excel-container tr:nth-child(even) {
        background-color: #f9f9f9;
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
        <h5>List for BOC</h5>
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
                        $sql_getSo = "SELECT
                                      i.so_number 
                                      FROM item i 
                                      LEFT JOIN so_number s 
                                      ON i.so_number = s.so_number 
                                      WHERE i.is_bocUpload IN ('no') 
                                        AND s.`status` IN ('pending') 
                                        AND i.`status` IN ('pending') 
                                      GROUP BY i.so_number";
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
                    <button type="button" id="so_submit" name="so_submit" class="btn btn-success btn-sub-1" disabled>SUBMIT</button>
                    <!--<button type="button" id="test_button" class="btn btn-info">Test</button>-->
                  </div>
                  <p id="errorlogs"></p>
                </form>
              </div>
            </div>
          </div>



          <div class="span6">
            <div class="widget-box">

              <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                <h5>FILE SELECTION</h5>

              </div>
              <div class="widget-content">
               <!-- <form action="" method="post" enctype="multipart/form-data" class="form-horizontal">
                  <input type="file" name="file_data" id="file_data" multiple accept=".xlsx, .pdf" />&nbsp;&nbsp;
                  <button type="button" id="btn_preview" name="btn_preview">Preview</button>
                  <input type="submit" class="preview" name="preview" value="Preview" />
                  <input type="submit" class="save" name="save" value="Save" />
                  <input type="submit" class="remove" name="remove_all" value="Remove Files" />
                  <input type="submit" class="clear" name="clear" value="Clear Selection" />
                </form>-->

                 <form action="" method="post" enctype="multipart/form-data" class="form-horizontal">
                  <input type="file" name="file_data" id="file_data" multiple accept=".xlsx, .pdf" />&nbsp;&nbsp;
                  <button type="button" id="btn_preview" class="btn btn-info" name="btn_preview">Preview</button> >>>
                  <button type="button" id="btn_dc" class="btn btn-info" name="btn_dc">Data Check</button> >>>
                  <button type="button" id="btn_save" class="btn btn-info" name="btn_save">Save</button>
                </form>



              </div>
            </div>
          </div>


        </div>
      </div>

      <div class="container-fluid">
        <div class="widget-box">

          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
            <h5>INPUT</h5>
          </div>
          <!-- boc table or the first table id=tab1 -->
          <div class="scroll-container">
            <table id="mytable" class="table table-bordered">
              <thead>
                <tr>
                 <!-- <th class="th-fix"><i class="icon icon-file" style="font-size: 2em;"></i></th>-->
                  <th class="th-fix"></th>
                  <th class="th-fix">ITEM NUMBER</th>
                  <th class="th-fix">QTY</th>
                  <th class="th-fix">CATEGORY ITEM</th>
                  <th class="th-fix">SECTION</th>
                  <th class="th-fix">LCF</th>
                  <th class="th-fix">IUM</th>
                  <th class="th-fix">PANEL DESCRIPTION</th>
                  <th class="th-fix">PRODUCT LINE</th>
                  <th class="th-fix">DATE SUBMITTED</th>
                </tr>
              </thead>
              <tbody id="results">
                <!-- first table data show here-->
              </tbody>
            </table>

          </div>
        </div>
      </div>

      <div class="container-fluid">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
            <h5>FILE PREVIEW</h5>
          </div>
      
        <div id="preview-container"></div>
        <!-- second table data show here -->
        </div>
      </div>


<!-- Add a JavaScript code to handle the new button click event -->
<script>
  /*$('#test_button').click(function() {
    var sonum = $("#so_number").val(); 
    $.ajax({
      type: "POST",
      url: "process_mer/boc_pls_tbl.php",
      data: {
        test: "test this word",
        sonum: sonum // add sonum to the data object
      },
      success: function(data) {
        if (data) {
          $('#results').html(data);
        } else {
          alert("No data received!");
        }
      }
    })
  })*/
</script>





    </div><!--wag mag lagay nan mga div class pababa dito eto na kasi yun div id of content-->




    <script>
      $(document).ready(function() {
        $('#btn-check').click(function() {
          $('input:checkbox').prop('checked', true);
        })
        $('#btn-uncheck').click(function() {
          $('input:checkbox').prop('checked', false);
        })
        //for the dynamic change or popullate the data
        $("#so_number").change(function() {
          sonum = $("#so_number").val();
          $('#so_submit').removeAttr('disabled', 'disabled');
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


//start the files here 
        var formData, file, sonum;

        //send the so_number to trigger the first table preview
        $('#so_submit').click(function() {
        sonum = $("#so_number").val();
        $.ajax({
          type: "POST",
          url: "process_mer/boc_pls_tbl.php",
          data: {
            sonum: sonum
          },
          success: function(data) {
              var $html = $(data); // parse the HTML response
              $('#results').html($html); // display the table HTML
              var itemNumbers = []; // array to store item numbers
              $html.filter('tr').each(function() {
                  var $row = $(this);
                  var itemNumber = $row.find('td:eq(1)').text(); // get the text of the 2nd row <td> (item_number)
                  itemNumbers.push(itemNumber);
              });
              itemNumsFromTbl = itemNumbers; // store the item numbers in a variable
          }
        })
        })

        //send the data of excel in this ajax to prevent refreshing of the web and show the second table 
        $('#btn_preview').click(function(){
             formData = new FormData();
            var fileInput = $('#file_data')[0];
             file = fileInput.files[0];
            if (fileInput.files.length === 0) {
                alert('No file selected');
                return; 
            }
            formData.append('file_data', file);
            $.ajax({
                type: 'POST',
                url: 'process_mer/boc_pls_preview.php',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    var responseData = JSON.parse(response); // parse the JSON string into an object
                    $('#preview-container').html(responseData.table_html); // display the table HTML
                    itemNumsFromExcel = responseData.item_nums_excel; //an dito yun mga item_numbers global call dont use var,let,const
                }
            });
        });
      //comparing data
    
$('#btn_dc').click(function(){
  //console.log(itemNumsFromExcel);//the item_numbers from excel
  //console.log(itemNumsFromTbl);
  var merge_item_excel = itemNumsFromExcel;
  var merge_item_tbl = itemNumsFromTbl;




});



      });
    </script>

    <script>
      $(function() {
        $('[data-toggle="tooltip"]').tooltip()
      })
    </script>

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


  <?php
} else {
  header("location:../index.php");
}
  ?>

  </body>

  </html>