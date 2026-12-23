<?php
header("Content-Type: application/json");

include 'connection.php';

try {
    $sq = Database::search("SELECT COUNT(`id`) AS `students` FROM `users`");
    $dt = $sq->fetch_assoc();
    if ($dt["students"] == null) {
        $dt["students"] = 0;
    }
    $sq1 = Database::search("SELECT COUNT(`id`) AS `events` FROM `events`");
    $dt1 = $sq1->fetch_assoc();
    if ($dt1["events"] == null) {
        $dt1["events"] = 0;
    }
    $sq2 = Database::search("SELECT COUNT(`id`) AS `registrations` FROM `registrations`");
    $dt2 = $sq2->fetch_assoc();
    if ($dt2["registrations"] == null) {
        $dt2["registrations"] = 0;
    }
    $sq3 = Database::search("SELECT COUNT(`id`) AS `institutions` FROM `institutions`");
    $dt3 = $sq3->fetch_assoc();
    if ($dt3["institutions"] == null) {
        $dt3["institutions"] = 0;
    }

    echo json_encode([
        "status" => "success",
        "students" => $dt["students"],
        "events" => $dt1["events"],
        "registrations" => $dt2["registrations"],
        "institutions" => $dt3["institutions"]
    ]);
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
