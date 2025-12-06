<?php
require_once 'Database.php';

header("Content-Type: application/json");

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

switch ($method) {
    case 'GET':
        Database::setDB();

        $cnx = Database::getConnection();

        if (isset($_GET['id'])) {
            $id = $_GET['id'];

            $stmt = $cnx->query("SELECT * FROM debts WHERE id = '$id' limit 1");
            $lote = $stmt->fetchArray(SQLITE3_ASSOC);

            $cnx->close();

            if($lote) {
                echo json_encode($lote);
            } else {
                echo json_encode((object)[]);
            }
        } else {
            echo json_encode((object)[]);
        }
        break;

    default:
        echo json_encode(["message" => "Invalid request method"]);
        break;
}
