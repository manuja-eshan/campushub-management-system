<?php
header("Content-Type: application/json");
include 'connection.php';

$typeId = $_POST["typeId"];
$page = (int)$_POST["page"];

$resultsPerPage = 6;
$offset = ($page - 1) * $resultsPerPage;

try {
    $sq = Database::search("SELECT COUNT(*) AS total 
                FROM `events` AS `e` 
                INNER JOIN `images` AS `i` ON `e`.`id` = `i`.`events_id` 
                WHERE `e`.`event_types_id` = '" . $typeId . "'");

    $dt = $sq->fetch_assoc();
    $total_pages = ceil($dt["total"] / $resultsPerPage);

    $sq1 = Database::search("SELECT `e`.`id`, `e`.`title`, `e`.`description`, `i`.`path` 
          FROM `events` AS `e` 
          INNER JOIN `images` AS `i` ON `e`.`id` = `i`.`events_id` 
          WHERE `e`.`event_types_id` = '" . $typeId . "' 
          LIMIT $resultsPerPage OFFSET $offset");;

    $num = $sq1->num_rows;

    if ($num > 0) {
        $dt = [];
        for ($i = 0; $i < $num; $i++) {
            $dt[] = $sq1->fetch_assoc();
        }

        echo json_encode(["status" => "success", "results" => $dt, "total_pages" => (int)$total_pages, "current_page" => $page]);
    } else {
        echo json_encode(["status" => "error", "message" => "No Events Found"]);
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
