<?php
header("Content-Type: application/json");

include 'connection.php';

$announcementId = $_POST["announcementId"];

try {
    if (empty($announcementId)) {
        echo json_encode(["status" => "error", "message" => "Announcement ID is required"]);
    } else {
        $sq = Database::iud("DELETE FROM `announcements` WHERE `id` = '" . $announcementId . "'");
        echo json_encode(["status" => "success", "message" => "Announcement deleted successfully!"]);
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
