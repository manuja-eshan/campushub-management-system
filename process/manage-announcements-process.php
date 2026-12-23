<?php
header("Content-Type: application/json");

include 'connection.php';

$title = $_POST["title"];
$eventType = $_POST["eventType"];
$date = $_POST["date"];
$description = $_POST["description"];

try {
    if (empty($title)) {
        echo json_encode(["status" => "error", "message" => "Please enter the title"]);
    } else if (strlen($title) > 100) {
        echo json_encode(["status" => "error", "message" => "Title should not exceed 100 characters"]);
    } else if (strlen($title) < 4) {
        echo json_encode(["status" => "error", "message" => "Title should be at least 4 characters long"]);
    } else if (is_numeric($title)) {
        echo json_encode(["status" => "error", "message" => "Title should not be numeric"]);
    } else if ($eventType == "0") {
        echo json_encode(["status" => "error", "message" => "Please select a category"]);
    } else if (empty($date)) {
        echo json_encode(["status" => "error", "message" => "Please select a date"]);
    } else if (empty($description)) {
        echo json_encode(["status" => "error", "message" => "Please enter the description"]);
    } else if (strlen($description) > 500) {
        echo json_encode(["status" => "error", "message" => "Description should not exceed 500 characters"]);
    } else if (strlen($description) < 10) {
        echo json_encode(["status" => "error", "message" => "Description should be at least 10 characters long"]);
    } else {
        $sq = Database::search("SELECT * FROM `announcements` WHERE `title` = '" . $title . "'");
        $num = $sq->num_rows;
        if ($num > 0) {
            echo json_encode(["status" => "error", "message" => "An announcement with the same title already exists"]);
        } else {
            Database::iud("INSERT INTO `announcements`(`title`,`date`,`description`,`event_types_id`)
            VALUES('" . $title . "','" . $date . "','" . $description . "','" . $eventType . "')");
            echo json_encode(["status" => "success", "message" => "Announcement added successfully"]);
        }
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
