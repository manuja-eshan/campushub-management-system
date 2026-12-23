<?php
session_start();
header("Content-Type: application/json");

include 'connection.php';

$message = $_POST["message"];
try {
    if (empty($message)) {
        echo json_encode(["status" => "error", "message" => "Message cannot be empty"]);
    } else if (strlen($message) > 500) {
        echo json_encode(["status" => "error", "message" => "Message cannot exceed 500 characters"]);
    } else if (strlen($message) < 5) {
        echo json_encode(["status" => "error", "message" => "Message must be at least 5 characters long"]);
    } else if (is_numeric($message)) {
        echo json_encode(["status" => "error", "message" => "Message cannot be all numeric"]);
    } else {
        if (!isset($_SESSION["user"])) {
            echo json_encode(["status" => "error", "message" => "Please log in first to send a message"]);
        } else {
            $userId = $_SESSION["user"]["id"];
            Database::iud("INSERT INTO `messages` (`message`,`users_id`) VALUES ('" . $message . "', '" . $userId . "')");
            echo json_encode(["status" => "success", "message" => "Message sent successfully"]);
        }
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
