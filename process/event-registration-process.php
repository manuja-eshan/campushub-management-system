<?php
session_start();
header("Content-Type: application/json");

include 'connection.php';

$eventId = $_POST["eventId"];

//set date
$dt = new DateTime();
$tz = new DateTimeZone("Asia/Colombo");
$dt->setTimezone($tz);
$date = $dt->format("Y-m-d");

//set status
$statusId = 1;

try {
    if (!isset($_SESSION["user"])) {
        echo json_encode(["status" => "error", "message" => "Please log in first to register for the event"]);
    } else {
        $userId = $_SESSION["user"]["id"];
        $sq = Database::search("SELECT * FROM `registrations` WHERE `users_id` = '" . $userId . "' AND `events_id` = '" . $eventId . "'");
        $num = $sq->num_rows;
        if ($num > 0) {
            echo json_encode(["status" => "error", "message" => "You have already registered for this event"]);
        } else {
            Database::iud("INSERT INTO `registrations` (`users_id`,`events_id`,`status_id`,`registered_at`) 
            VALUES ('" . $userId . "','" . $eventId . "','" . $statusId . "','" . $date . "')");
            echo json_encode(["status" => "success", "message" => "You have successfully registered for the event!"]);
        }
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
