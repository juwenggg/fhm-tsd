<?php
include('dbconnection.php');

$query = "
    SELECT 
        sn.so_number,
        i.item_number,
        i.qty,
        i.panel_desc
    FROM 
        so_number sn
    LEFT JOIN 
        item i ON sn.so_number = i.so_number
    LEFT JOIN 
        item_part_body ipb ON i.item_id = ipb.id
";

$result = $conn->query($query);

if (!$result) {
    die("Error fetching data: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FPFT - SO Details</title>
    <script>
        function printRow(soNumber, itemNumber) {
            console.log('SO Number:', soNumber);
            console.log('Item Number:', itemNumber);
            window.location.href = 'test.php?so_number=' + encodeURIComponent(soNumber) + '&item_number=' + encodeURIComponent(itemNumber);

        }
    </script>
</head>
<body>
    <h1>FPFT TABLE</h1>

    <table border="1">
        <thead>
            <style>
                table {
                    border-collapse: collapse;
                    width: 100%;
                }

                th, td {
                    text-align: left;
                    padding: 8px;
                }

                tr:nth-child(even) {
                    background-color: #f2f2f2
                }

                th {
                    background-color: #4CAF50;
                    color: white;
                }

            </style>

            <tr>
                <th>SO Number</th>
                <th>Item Number</th>
                <th>Quantity</th>
                <th>Panel Description</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['so_number']) . "</td>";
                echo "<td>" . htmlspecialchars($row['item_number']) . "</td>";
                echo "<td>" . htmlspecialchars($row['qty']) . "</td>";
                echo "<td>" . nl2br(htmlspecialchars($row['panel_desc'])) . "</td>";
                echo "<td><button onclick=\"printRow('" . htmlspecialchars($row['so_number']) . "', '" . htmlspecialchars($row['item_number']) . "')\">View FPFT</button></td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>
<?php
$conn->close();

