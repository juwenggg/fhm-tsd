<?php
    session_start();
    include("../../connection/connection.php");
    $so_number = $_POST['so_number'];

    $sql = "SELECT i.*, s.* FROM item i LEFT JOIN so_number s ON i.so_number = s.so_number WHERE i.item_type = 'm' AND i.is_bocUpload = 'yes' AND i.so_number = '$so_number' GROUP BY i.so_number, i.item_number";
    $result = $con->query($sql);
    $count = mysqli_num_rows($result);
    if($count > 0) {
        while($row = $result->fetch_assoc()) {
?>
            <tr>
                <td><input type="checkbox" id="monum" name="monum" value="<?php// echo $row['mo_number'] ?>"></td>
                <td><?php echo $row['so_number'] ?></td>
                <td><?php echo $row['prject_name'] ?></td>
                <td><?php echo $row['cust_name'] ?></td>
                <td><?php echo $row['item_number'] ?></td>
                <td><?php echo $row['qty'] ?></td>
                <td ><input type="number" id="qty" disabled/></td>
            </tr>
<?php
        }
    }
?>