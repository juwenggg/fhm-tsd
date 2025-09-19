<?php
session_start();
include("../../../connection/connection.php");
date_default_timezone_set("Asia/Manila");
if (isset($_SESSION['username']) && $_SESSION['department'] == "ppic") {


 /*
//$ppicIds = $_POST['ppic_ids'];
 $ppic_id = explode(", ", $ppicIds);
foreach ($ppic_id as $id) {
   $sql = "SELECT
           ep.po_number,
           ep.date_input,
           po.supplier,
           ep.ppic_id,
           ep.so_number,
           ep.po_status
           FROM mer_ppic ep
           LEFT JOIN mer_po po ON ep.po_number = po.po_number
           WHERE ep.ppic_id = '$id'";
         }*/

  $so = $_POST['so_num'];
  $itm = $_POST['itm_num'];

$sql = "SELECT
           ep.po_number,
           ep.date_input,
           po.supplier,
           ep.ppic_id,
           ep.po_status,
           ep.so_number,
           ep.item_number
           FROM mer_ppic ep
           LEFT JOIN mer_po po ON ep.po_number = po.po_number
           WHERE ep.so_number = '$so' AND ep.item_number = '$itm'";
         $res = $con->query($sql);
         if($res->num_rows>0){
          while ($row = $res->fetch_assoc()) {
            $lock = $row['po_status'];
            ?>
            <tr>
              <td><?php echo $row['po_number']; ?></td>
              <td><?php echo $row['date_input']; ?></td>
              <td><?php echo $row['supplier']; ?></td>
              <td>
                <?php if($lock != 'Completed'){ ?>
                <button data-btn-id="<?php echo $row['ppic_id'] ?>" class="delete-btn">DELETE<!--<i class="icon icon-trash"></i></button>--></button>
                <?php }else{ ?>
                 <div class="center-checkbox"><i class="icon icon-lock" style="font-size: 2em;"></i></div>
                <?php } ?>
              </td>
            </tr>
            <?php
          }
        }
//}


      }