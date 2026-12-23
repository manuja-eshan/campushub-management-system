<?php
header("Content-Type: application/json");

include 'connection.php';

$eventName = $_POST["eventName"];
$eventType = $_POST["eventType"];
$eventDate = $_POST["eventDate"];
$eventTime = $_POST["eventTime"];
$eventVenue = $_POST["eventVenue"];
$eventDescription = $_POST["eventDescription"];

//Allow Image Extension
$allowed_image_extensions = "image/jpeg";

try {
    if (empty($eventName)) {
        echo json_encode(["status" => "error", "message" => "Event name is cannot be empty"]);
    } else if (strlen($eventName) > 100) {
        echo json_encode(["status" => "error", "message" => "Event name cannot be more than 100 characters"]);
    } else if (strlen($eventName) < 5) {
        echo json_encode(["status" => "error", "message" => "Event name cannot be less than 5 characters"]);
    } else if ($eventType == "0") {
        echo json_encode(["status" => "error", "message" => "Please select event type"]);
    } else if (empty($eventDate)) {
        echo json_encode(["status" => "error", "message" => "Event date is cannot be empty"]);
    } else if (empty($eventTime)) {
        echo json_encode(["status" => "error", "message" => "Event time is cannot be empty"]);
    } else if (empty($eventVenue)) {
        echo json_encode(["status" => "error", "message" => "Event venue is cannot be empty"]);
    } else if (strlen($eventVenue) > 100) {
        echo json_encode(["status" => "error", "message" => "Event venue cannot be more than 100 characters"]);
    } else if (strlen($eventVenue) < 5) {
        echo json_encode(["status" => "error", "message" => "Event venue cannot be less than 5 characters"]);
    } else if (empty($eventDescription)) {
        echo json_encode(["status" => "error", "message" => "Event description is cannot be empty"]);
    } else if (strlen($eventDescription) > 500) {
        echo json_encode(["status" => "error", "message" => "Event description cannot be more than 500 characters"]);
    } else if (strlen($eventDescription) < 10) {
        echo json_encode(["status" => "error", "message" => "Event description cannot be less than 10 characters"]);
    } else if (empty($_FILES["eventImage"])) {
        echo json_encode(["status" => "error", "message" => "Event image is required"]);
    } else if ($_FILES["eventImage"]["type"] != $allowed_image_extensions) {
        echo json_encode(["status" => "error", "message" => "Only JPEG images are allowed"]);
    } else {
        $sq = Database::search("SELECT * FROM `events` WHERE `title` = '" . $eventName . "' AND `date` = '" . $eventDate . "'");
        $num = $sq->num_rows;
        if ($num > 0) {
            echo json_encode(["status" => "error", "message" => "Event already exists"]);
        } else {
            Database::iud("INSERT INTO `events`(`title`,`date`,`time`,`venue`,`description`,`event_types_id`)
            VALUES('" . $eventName . "', '" . $eventDate . "','" . $eventTime . "','" . $eventVenue . "','" . $eventDescription . "','" . $eventType . "')");

            $sq1 = Database::search("SELECT * FROM `events` WHERE `title` = '" . $eventName . "'");
            $num1 = $sq1->num_rows;
            if ($num1 > 0) {
                $event = $sq1->fetch_assoc();
                $eventId = $event["id"];

                $path = "../assets/EventImage/" . $eventId . ".jpeg";
                move_uploaded_file($_FILES["eventImage"]["tmp_name"], $path);

                Database::iud("INSERT INTO `images`(`path`, `events_id`) VALUES('" . $path . "','" . $eventId . "')");
                echo json_encode(["status" => "success", "message" => "Event saved successfully!"]);
            } else {
                echo json_encode(["status" => "error", "message" => "Event not found"]);
            }
        }
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
