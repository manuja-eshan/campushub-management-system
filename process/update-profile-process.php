<?php
session_start();
header("Content-Type: application/json");

include 'connection.php';

$firstName = $_POST["firstName"];
$lastName = $_POST["lastName"];
$mobile = $_POST["mobile"];

$userId = $_SESSION["user"]["id"];

try {
    if (empty($firstName) || empty($lastName) || empty($mobile)) {
        echo json_encode(["status" => "error", "message" => "Please fill all the fields"]);
    } elseif (strlen($firstName) < 3) {
        echo json_encode(["status" => "error", "message" => "First Name must be at least 3 characters long"]);
    } elseif (strlen($lastName) < 3) {
        echo json_encode(["status" => "error", "message" => "Last Name must be at least 3 characters long"]);
    } elseif (!is_string($firstName)) {
        echo json_encode(["status" => "error", "message" => "First Name must be a string"]);
    } elseif (!is_string($lastName)) {
        echo json_encode(["status" => "error", "message" => "Last Name must be a string"]);
    } elseif (strlen($mobile) < 10) {
        echo json_encode(["status" => "error", "message" => "Invalid Mobile Number. Please enter a 10-digit number"]);
    } else {
        Database::iud("UPDATE `users` SET `fname`='" . $firstName . "', `lname`='" . $lastName . "', `mobile`='" . $mobile . "' WHERE `id`='" . $userId . "'");
        echo json_encode(["status" => "success", "message" => "Profile updated successfully!"]);
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
