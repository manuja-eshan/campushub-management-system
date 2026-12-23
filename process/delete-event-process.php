<?php
header("Content-Type: application/json");

include 'connection.php';

$eventId = $_POST["eventId"];

try {
    if (empty($eventId)) {
        echo json_encode(["status" => "error", "message" => "Event ID is required"]);
    } else {
        Database::iud("DELETE FROM `images` WHERE `events_id` = '" . $eventId . "'");
        $sq = Database::search("SELECT * FROM `registrations` WHERE `events_id` = '" . $eventId . "'");
        $num = $sq->num_rows;
        if ($num > 0) {
            Database::iud("DELETE FROM `registrations` WHERE `events_id` = '" . $eventId . "'");
        } else {
            Database::iud("DELETE FROM `events` WHERE `id` = '" . $eventId . "'");
        }
        echo json_encode(["status" => "success", "message" => "Event deleted successfully!"]);
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
