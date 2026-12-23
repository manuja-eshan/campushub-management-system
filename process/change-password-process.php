<?php
session_start();
header("Content-Type: application/json");

include 'connection.php';

$currentPassword = $_POST["currentPassword"];
$newPassword = $_POST["newPassword"];
$confirmPassword = $_POST["confirmPassword"];

$userId = $_SESSION["user"]["id"];

//new password hashing
$newHashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);

try {
    if (empty($currentPassword)) {
        echo json_encode(["status" => "error", "message" => "Please enter your current password"]);
    } else if (empty($newPassword)) {
        echo json_encode(["status" => "error", "message" => "Please enter your new password"]);
    } else if (empty($confirmPassword)) {
        echo json_encode(["status" => "error", "message" => "Please confirm your new password"]);
    } elseif (strlen($newPassword) < 8) {
        echo json_encode(["status" => "error", "message" => "Password must be at least 8 characters long"]);
    } else if (strlen($newPassword) > 16) {
        echo json_encode(["status" => "error", "message" => "Password is too long. Please use between 8 and 15 characters"]);
    } else if ($newPassword !== $confirmPassword) {
        echo json_encode(["status" => "error", "message" => "New password and confirm password do not match"]);
    }else if ($currentPassword === $newPassword) {
        echo json_encode(["status" => "error", "message" => "New password cannot be the same as the current password"]);
    } else {
        $sq = Database::search("SELECT * FROM `users` WHERE `id` = '" . $userId . "'");
        $dt = $sq->fetch_assoc();
        $db_hashing_pw = $dt["password"];
        if (password_verify($currentPassword, $db_hashing_pw)) {
            Database::iud("UPDATE `users` SET `password`='" . $newHashedPassword . "' WHERE `id`='" . $userId . "'");
            echo json_encode(["status" => "success", "message" => "Password changed successfully!"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Current password is incorrect"]);
        }
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
