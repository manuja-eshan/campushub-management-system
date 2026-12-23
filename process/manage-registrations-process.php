<?php
header("Content-Type: application/json");

include 'connection.php';

$searchInput = $_POST["searchInput"];
$eventSelect = $_POST["eventSelect"];
try {
    if (empty($searchInput) && $eventSelect == 0) {
        echo json_encode(["status" => "error", "message" => "Please Enter Search Input or Select an Event"]);
        exit();
    }
    if (!empty($searchInput) && !filter_var($searchInput, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["status" => "error", "message" => "Invalid Email Address"]);
        exit();
    }

    if ($searchInput == "") {
        $sq = Database::search("SELECT `u`.`id`, `u`.`fname`, `u`.`lname`, `u`.`email`, `e`.`title`,`r`.`registered_at` 
              FROM `users` AS `u`
              INNER JOIN `registrations` AS `r` ON `r`.`users_id` = `u`.`id` 
              INNER JOIN `events` AS `e` ON `r`.`events_id` = `e`.`id` 
              WHERE `e`.`id` = '" . $eventSelect . "'");

        $num = $sq->num_rows;
        if ($num > 0) {
            $dt = [];
            for ($i = 0; $i < $num; $i++) {
                $row = $sq->fetch_assoc();
                $dt[] = $row;
            }
            echo json_encode(["status" => "success", "results" => $dt]);
        } else {
            echo json_encode(["status" => "error", "message" => "No registrations found for the selected event"]);
        }
    } else if ($eventSelect == 0) {
        $sq1 = Database::search("SELECT `u`.`id`, `u`.`fname`, `u`.`lname`, `u`.`email`, `e`.`title`,`r`.`registered_at` 
              FROM `users` AS `u`
              INNER JOIN `registrations` AS `r` ON `r`.`users_id` = `u`.`id` 
              INNER JOIN `events` AS `e` ON `r`.`events_id` = `e`.`id` 
              WHERE `u`.`email` = '" . $searchInput . "'");

        $num1 = $sq1->num_rows;
        if ($num1 > 0) {
            $dt1 = [];
            for ($i = 0; $i < $num1; $i++) {
                $row = $sq1->fetch_assoc();
                $dt1[] = $row;
            }
            echo json_encode(["status" => "success", "results" => $dt1]);
        } else {
            echo json_encode(["status" => "error", "message" => "No registrations found for the specified email"]);
        }
    } else {
        $sq2 = Database::search("SELECT `u`.`id`, `u`.`fname`, `u`.`lname`, `u`.`email`, `e`.`title`,`r`.`registered_at` 
              FROM `users` AS `u`
              INNER JOIN `registrations` AS `r` ON `r`.`users_id` = `u`.`id` 
              INNER JOIN `events` AS `e` ON `r`.`events_id` = `e`.`id` 
              WHERE `u`.`email` = '" . $searchInput . "' AND `e`.`id` = '" . $eventSelect . "'");

        $num2 = $sq2->num_rows;
        if ($num2 > 0) {
            $dt2 = [];
            for ($i = 0; $i < $num2; $i++) {
                $row = $sq2->fetch_assoc();
                $dt2[] = $row;
            }
            echo json_encode(["status" => "success", "results" => $dt2]);
        } else {
            echo json_encode(["status" => "error", "message" => "No registrations found for the specified email and event"]);
        }
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
