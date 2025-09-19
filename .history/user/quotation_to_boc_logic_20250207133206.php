<php?

session_start();
  include("../connection/connection.php");
  if($_SESSION['department']=="tsd"){

    $userId = $_SESSION['id']; 

// include("../connection/connection.php");
// Autoload the PHPSpreadsheet library
require 'vendor/autoload.php';

// $host = "localhost";
// $username = "root";
// $password = "";
// $dbname = "fhe_mer";

try {
// Create a PDO connection
$pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
die("Could not connect to the database: " . $e->getMessage());
}

<?