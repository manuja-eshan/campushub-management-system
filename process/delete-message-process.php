<?php
header("Content-Type: application/json");
include 'connection.php';

$messageId = $_POST["messageId"];
try {
    Database::iud("DELETE FROM `messages` WHERE `id` = '$messageId'");
    echo json_encode(["status" => "success", "message" => "Message deleted successfully!"]);
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
