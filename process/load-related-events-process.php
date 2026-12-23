<?php
header("Content-Type: application/json");

include 'connection.php';

$eventId = $_POST["eventId"];
try {
    $sq = Database::search("SELECT * FROM `events` WHERE `id` = '" . $eventId . "'");
    $dt = $sq->fetch_assoc();
    $event_type_id = $dt["event_types_id"];
    $sq1 = Database::search("SELECT `e`.`id`, `e`.`title`, `i`.`path` 
                  FROM `events` AS `e` 
                  INNER JOIN `images` AS `i` ON `e`.`id` = `i`.`events_id` 
                  WHERE `e`.`event_types_id` = '" . $event_type_id . "' 
                  AND `e`.`id` != '" . $eventId . "' 
                  LIMIT 3");
    $num = $sq1->num_rows;
    if ($num > 0) {
        $dt = [];
        for ($i = 0; $i < $num; $i++) {
            $row = $sq1->fetch_assoc();
            $dt[] = $row;
        }
        echo json_encode(["status" => "success", "results" => $dt]);
    } else {
        echo json_encode(["status" => "error", "message" => "No related events found"]);
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
