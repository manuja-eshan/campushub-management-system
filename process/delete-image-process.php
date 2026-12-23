<?php
header("Content-Type: application/json");

include 'connection.php';

$imageId = $_POST["imageId"];

try {
    if (empty($imageId)) {
        echo json_encode(["status" => "error", "message" => "Image ID is required"]);
    } else {
        Database::iud("DELETE FROM `gallery` WHERE `id` = '" . $imageId . "'");
        echo json_encode(["status" => "success", "message" => "Image deleted successfully!"]);
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
