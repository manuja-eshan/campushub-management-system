<?php
header("Content-Type: application/json");

include 'connection.php';

$studentId = $_POST["studentId"];

try {
    if (empty($studentId)) {
        echo json_encode(["status" => "error", "message" => "Student ID is required"]);
    } else {
        $sq1 = Database::search("SELECT * FROM `registrations` WHERE `users_id` = '" . $studentId . "'");
        $sq2 = Database::search("SELECT * FROM `messages` WHERE `users_id` = '" . $studentId . "'");
        $num1 = $sq1->num_rows;
        $num2 = $sq2->num_rows;
        if ($num1 > 0 && $num2 > 0) {
            Database::iud("DELETE FROM `registrations` WHERE `users_id` = '" . $studentId . "'");
            Database::iud("DELETE FROM `messages` WHERE `users_id` = '" . $studentId . "'");
            $sq = Database::iud("DELETE FROM `users` WHERE `id` = '" . $studentId . "'");
            echo json_encode(["status" => "success", "message" => "Student deleted successfully!"]);
        } else if ($num1 > 0) {
            Database::iud("DELETE FROM `registrations` WHERE `users_id` = '" . $studentId . "'");
            $sq = Database::iud("DELETE FROM `users` WHERE `id` = '" . $studentId . "'");
            echo json_encode(["status" => "success", "message" => "Student deleted successfully!"]);
        } else if ($num2 > 0) {
            Database::iud("DELETE FROM `messages` WHERE `users_id` = '" . $studentId . "'");
            $sq = Database::iud("DELETE FROM `users` WHERE `id` = '" . $studentId . "'");
            echo json_encode(["status" => "success", "message" => "Student deleted successfully!"]);
        } else {
            echo json_encode(["status" => "success", "message" => "Student deleted successfully!"]);
        }
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
