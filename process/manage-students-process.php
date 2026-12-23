<?php
header("Content-Type: application/json");

include 'connection.php';

$searchInput = $_POST["searchInput"];

try {
    if (empty($searchInput)) {
        echo json_encode(["status" => "error", "message" => "Please enter an email to search for students"]);
    } elseif (!filter_var($searchInput, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["status" => "error", "message" => "Invalid Email Address"]);
    } else {
        $sq = Database::search("SELECT `id`,`fname`,`lname`,`email`,`mobile` FROM `users` WHERE `email` = '" . $searchInput . "'");
        $num = $sq->num_rows;
        if ($num > 0) {
            $dt = $sq->fetch_assoc();
            echo json_encode(["status" => "success", "data" => $dt]);
        } else {
            echo json_encode(["status" => "error", "message" => "No students found with the provided email"]);
        }
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
