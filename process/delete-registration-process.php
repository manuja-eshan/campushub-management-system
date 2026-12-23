<?php
header("Content-Type: application/json");

include 'connection.php';

$studentId = $_POST["studentId"];
$eventTitle = $_POST["eventTitle"];

try {
    if (empty($studentId) || empty($eventTitle)) {
        echo json_encode(["status" => "error", "message" => "Student ID and Event Title are required"]);
    } else {
        $sq = Database::search("SELECT * FROM `events` WHERE `title` = '" . $eventTitle . "'");
        $num = $sq->num_rows;
        if ($num > 0) {
            $dt = $sq->fetch_assoc();
            $eventId = $dt["id"];
            $sq1 = Database::search("SELECT * FROM `registrations` WHERE `users_id` = '" . $studentId . "' AND `events_id` = '" . $eventId . "'");
            $num1 = $sq1->num_rows;
            if ($num1 > 0) {
                Database::iud("DELETE FROM `registrations` WHERE `users_id` = '" . $studentId . "' AND `events_id` = '" . $eventId . "'");
                echo json_encode(["status" => "success", "message" => "Registration deleted successfully!"]);
            } else {
                echo json_encode(["status" => "error", "message" => "Registration not found for the specified student and event"]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "Event not found"]);
        }
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
