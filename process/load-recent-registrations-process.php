<?php
header("Content-Type: application/json");

include 'connection.php';

//set date
$dt = new DateTime();
$tz = new DateTimeZone("Asia/Colombo");
$dt->setTimezone($tz);
$date = $dt->format("Y-m-d");

try {
    $sq = Database::search("SELECT `u`.`id`, `u`.`fname`, `u`.`lname`, `u`.`email`, `e`.`title` 
              FROM `users` AS `u`
              INNER JOIN `registrations` AS `r` ON `r`.`users_id` = `u`.`id` 
              INNER JOIN `events` AS `e` ON `r`.`events_id` = `e`.`id` 
              WHERE `r`.`registered_at` = '".$date."' 
              ORDER BY `r`.`id` DESC LIMIT 5");

    $num = $sq->num_rows;
    if ($num > 0) {
        $dt = [];
        for ($i = 0; $i < $num; $i++) {
            $row = $sq->fetch_assoc();
            $dt[] = $row;
        }
        echo json_encode(["status" => "success", "results" => $dt]);
    } else {
        echo json_encode(["status" => "error", "message" => "No registrations found for today"]);
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
