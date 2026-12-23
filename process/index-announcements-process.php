<?php
header("Content-Type: application/json");

include 'connection.php';

try {
    $sq = Database::search("SELECT `a`.`id`,`a`.`title`,`a`.`description`, `et`.`name`,`a`.`date`
    FROM `announcements` AS `a`
    INNER JOIN `event_types` AS `et` ON `a`.`event_types_id` = `et`.`id` ORDER BY `a`.`id` DESC");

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
