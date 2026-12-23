<?php
session_start();
header("Content-Type: application/json");

include 'connection.php';

try {
    if (!isset($_SESSION["user"])) {
        echo json_encode(["status" => "error", "message" => "Please log in first to view your profile"]);
    } else {
        $userId = $_SESSION["user"]["id"];
        $sq = Database::search("SELECT `u`.`fname`,`u`.`lname`,`u`.`email`,`u`.`mobile`,`i`.`name` FROM `users` AS `u` 
        INNER JOIN `institutions` AS `i` ON `u`.`institutions_id` = `i`.`id` WHERE `u`.`id` = '" . $userId . "'");
        $dt = $sq->fetch_assoc();

        echo json_encode(["status" => "success", "data" => $dt]);
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
