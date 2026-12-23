<?php
header("Content-Type: application/json");

include 'connection.php';

try {
    $sq = Database::search("SELECT `title`, `date` FROM `announcements`");

    $num = $sq->num_rows;
    if ($num > 0) {
        $dt1 = [];
        for ($i = 0; $i < $num; $i++) {
            $row = $sq->fetch_assoc();
            $dt1[] = $row;
        }
        echo json_encode(["status" => "success", "results" => $dt1]);
    } else {
        echo json_encode(["status" => "error", "message" => "No announcements found"]);
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}