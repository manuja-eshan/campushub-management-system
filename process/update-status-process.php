<?php
header("Content-Type: application/json");

include 'connection.php';

$studentId = $_POST["studentId"];
try {
    if (empty($studentId)) {
        echo json_encode(["status" => "error", "message" => "Student Id cannot be empty"]);
    } else {
        $sq = Database::search("SELECT * FROM `users` WHERE `id` = '" . $studentId . "'");
        $num = $sq->num_rows;
        if ($num > 0) {
            $dt = $sq->fetch_assoc();
            if ($dt["status_id"] == 1) {
                Database::iud("UPDATE `users` SET `status_id` = '2' WHERE `id` = '" . $studentId . "'");
                echo json_encode(["status" => "success", "message" => "Student Deactivated Successfully!"]);
            } else {
                Database::iud("UPDATE `users` SET `status_id` = '1' WHERE `id` = '" . $studentId . "'");
                echo json_encode(["status" => "success", "message" => "Student Activated Successfully!"]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "No student found with this Id"]);
        }
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
