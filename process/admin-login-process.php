<?php
session_start();
header("Content-Type: application/json");

include 'connection.php';

$userName = $_POST["userName"];
$password = $_POST["password"];

try {
    if (empty($userName)) {
        echo json_encode(["status" => "error", "message" => "Please Enter User Name"]);
    } else if (empty($password)) {
        echo json_encode(["status" => "error", "message" => "Please Enter Password"]);
    } elseif (strlen($password) < 8) {
        echo json_encode(["status" => "error", "message" => "Password must be at least 8 characters long"]);
    } else if (strlen($password) > 16) {
        echo json_encode(["status" => "error", "message" => "Password is too long. Please use between 8 and 15 characters"]);
    } else {
        $sq = Database::search("SELECT * FROM `admins` WHERE `userName` = '" . $userName . "'");
        $num = $sq->num_rows;
        if ($num == 1) {
            $dt = $sq->fetch_assoc();
            if ($password === $dt["password"]) {
                //Set Session To Admin
                $_SESSION["admin"] = $dt;
                echo json_encode(["status" => "success", "message" => "Login successful!"]);
            } else {
                echo json_encode(["status" => "error", "message" => "Incorrect password. Please try again"]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "No admin found with this user name"]);
        }
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
