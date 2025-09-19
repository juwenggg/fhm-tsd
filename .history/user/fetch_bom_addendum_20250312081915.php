/*************  ✨ Codeium Command 🌟  *************/
<?php
// fetch_bom_addendum.php
require '../connection/connection.php';
header('Content-Type: application/json');

session_start();
if ($_SESSION['department'] == "tsd") {
    try {
        $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $so_number = $_POST['so_number'] ?? '';
        if (empty($so_number)) throw new Exception('SO number is required');

        // Get the latest addendum items for this SO
        $stmt = $pdo->prepare("
            SELECT bad.*
            FROM bom_add_deduc bad
            INNER JOIN (
                SELECT bom_body_id, MAX(id) as max_id
                FROM bom_add_deduc
                GROUP BY bom_body_id
            ) latest ON bad.id = latest.max_id
            WHERE bad.bom_header_id IN (
                SELECT id FROM item_bom_header WHERE so_number = :so_number
            )
        ");
        $stmt->execute(['so_number' => $so_number]);
        $latestAddendums = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Map the addendum data by body_id for easy access
        $addendumMap = [];
        foreach ($latestAddendums as $addendum) {
            $addendumMap[$addendum['boc_body_id']] = $addendum;
        }

        echo json_encode([
            'success' => true,
            'items' => $latestAddendums,
            'addendums' => $addendumMap
            'items' => $latestAddendums
        ]);

    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => $e->getMessage()
        ]);
    }
}
?>

/******  802f4f37-778c-41ab-a70f-265d0f29cfeb  *******/