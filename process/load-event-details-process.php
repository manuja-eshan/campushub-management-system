<?php
header("Content-Type: application/json");

include 'connection.php';

$eventId = $_POST["eventId"];
try {
    if (isset($eventId)) {
        $sq = Database::search("SELECT `e`.`id`, `e`.`title`, `e`.`date`, `e`.`time`, `e`.`venue`, `e`.`description`, `i`.`path`, `et`.`name` AS `event_type`
                  FROM `events` AS `e`
                  INNER JOIN `images` AS `i` ON `e`.`id` = `i`.`events_id`
                  INNER JOIN `event_types` AS `et` ON `e`.`event_types_id` = `et`.`id`
                  WHERE `e`.`id` = '" . $eventId . "'");
        $num = $sq->num_rows;
        if ($num > 0) {
            $dt = [];
            for ($i = 0; $i < $num; $i++) {
                $row = $sq->fetch_assoc();
                $dt[] = $row;
            }
            echo json_encode(["status" => "success", "results" => $dt]);
        } else {
            echo json_encode(["status" => "error", "message" => "No event found with this ID"]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Event ID is not set"]);
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
