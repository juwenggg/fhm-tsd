<?php
session_start();
include("../../connection/connection.php");   
$sonum =  stripslashes($_POST['sonum']);
$sonum = mysqli_real_escape_string($con, $sonum);
$sql = "SELECT 
        mt.item_number,
        s.prject_name,
        s.cust_name,
        i.qty,
        i.category_item,
        i.section,
        i.lcf,
        i.ium,
        i.panel_desc,
        i.prod_line,
        i.send_date,
        i.is_dp_received
        FROM merchandising_task mt 
        LEFT JOIN so_number s ON mt.so_number = s.so_number
        LEFT JOIN item i ON mt.so_number = i.so_number 
          AND mt.item_number = i.item_number
        WHERE 
        mt.so_number IN ('$sonum') 
          AND i.is_bocUpload IN ('no')
          AND mt.department_Id IN (1) ";
$result = mysqli_query($con,$sql);

if(mysqli_num_rows($result)>0){
    while($row = mysqli_fetch_assoc($result)) {
        $yes = $row['is_dp_received'];
?>
<tr class="even gradeA">
    <!--<td></td>-->
    <td>   
    <div class="center-checkbox"> <?php if($yes == 'yes') {?>
    <input  style="padding: 10px;" type="checkbox" name="check" id="check" class="ui-checkbox" value="<?php echo $row['item_number'] ?>">
    <?php } else { ?>
    <i style=" color:#fff; background:#ff1a1a; padding:5px; border-radius: 5px; border:1px solid gray;"  class="icon-exclamation-sign"></i><?php } ?>
    </div>
    </td>
    <td><?php echo $row['item_number'] ?></td>
    <td><?php echo $row['qty'] ?></td>
    <td><?php echo $row['category_item']; ?></td>
    <td><?php echo $row['section'] ?></td>
    <td><?php echo $row['lcf'] ?></td>
    <td><?php echo $row['ium'] ?></td>
    <td><?php echo $row['panel_desc'] ?></td>
    <td><?php echo $row['prod_line'] ?></td>
    <td><?php echo $row['send_date'] ?></td>
</tr> 

<?php
    }
}
?>


<!--sa baba hindi mag load eto sa taas kasi asa taas ang session at wala header tag dito panay table na -->
<style type="text/css">
    /*to center the checkbox*/
.center-checkbox {
  display: flex;
  justify-content: center;
}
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
</style> 