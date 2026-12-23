<?php
header("Content-Type: application/json");

include 'connection.php';

$institutionName = $_POST["institutionName"];

try {
    if (empty($institutionName)) {
        echo json_encode(["status" => "error", "message" => "Please Enter the Institute Name"]);
    } else if (strlen($institutionName) < 3) {
        echo json_encode(["status" => "error", "message" => "Institute Name must be at least 3 characters long"]);
    } else if (is_numeric($institutionName)) {
        echo json_encode(["status" => "error", "message" => "Institute Name must be a string"]);
    } else {
        $sq = Database::search("SELECT * FROM `institutions` WHERE `name` = '" . $institutionName . "'");
        $num = $sq->num_rows;

        if ($num > 0) {
            echo json_encode(["status" => "error", "message" => "Institution already exists"]);
        } else {
            Database::iud("INSERT INTO `institutions` (`name`) VALUES ('" . $institutionName . "')");
            echo json_encode(["status" => "success", "message" => "Institution saved successfully!"]);
        }
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
