<?php
header("Content-Type: application/json");

include 'connection.php';

try {
    $sq = Database::search("SELECT `e`.`id`, `e`.`title`,`e`.`date`, `i`.`path` 
                  FROM `events` AS `e` 
                  INNER JOIN `images` AS `i` ON `e`.`id` = `i`.`events_id` ORDER BY `e`.`date` ASC  
                  LIMIT 3");
    $num = $sq->num_rows;
    if ($num > 0) {
        $dt = [];
        for ($i = 0; $i < $num; $i++) {
            $row = $sq->fetch_assoc();
            $dt[] = $row;
        }
        echo json_encode(["status" => "success", "results" => $dt]);
    } else {
        echo json_encode(["status" => "error", "message" => "No events found"]);
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
