<?php
header("Content-Type: application/json");
include 'connection.php';

try {
    $sq = Database::search("SELECT `m`.`id`,`m`.`message`,`u`.`fname`,`u`.`lname`,`u`.`email` FROM `messages` AS `m`
    INNER JOIN `users` AS `u` ON `m`.`users_id` = `u`.`id` ORDER BY `m`.`id` DESC");
    $num = $sq->num_rows;
    if ($num > 0) {
        $dt = [];
        for ($i = 0; $i < $num; $i++) {
            $dt[] = $sq->fetch_assoc();
        }
        echo json_encode(["status" => "success", "results" => $dt]);
    } else {
        echo json_encode(["status" => "error", "message" => "No messages found."]);
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
