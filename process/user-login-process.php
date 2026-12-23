<?php
session_start();
header("Content-Type: application/json");

include 'connection.php';

$email = $_POST["email"];
$password = $_POST["password"];
$rememberMe = $_POST["rememberMe"];

try {
    if (empty($email)) {
        echo json_encode(["status" => "error", "message" => "Please Enter Email"]);
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["status" => "error", "message" => "Invalid Email Address"]);
    } else if (empty($password)) {
        echo json_encode(["status" => "error", "message" => "Please Enter Password"]);
    } elseif (strlen($password) < 8) {
        echo json_encode(["status" => "error", "message" => "Password must be at least 8 characters long"]);
    } else if (strlen($password) > 16) {
        echo json_encode(["status" => "error", "message" => "Password is too long. Please use between 8 and 15 characters"]);
    } else {
        $sq = Database::search("SELECT * FROM `users` WHERE `email` = '" . $email . "'");
        $num = $sq->num_rows;
        if ($num == 1) {
            $dt = $sq->fetch_assoc();
            $db_hashing_pw = $dt["password"];
            if (password_verify($password, $db_hashing_pw)) {
                if ($dt["status_id"] == 1) {
                    //Set Session To User
                    $_SESSION["user"] = $dt;
                    if ($rememberMe === "true") {
                        setcookie("email", $email, time() + (60 * 60 * 24 * 365), "/");
                        setcookie("password", $password, time() + (60 * 60 * 24 * 365), "/");
                    } else {
                        setcookie("email", "", time() - 3600, "/");
                        setcookie("password", "", time() - 3600, "/");
                    }
                    echo json_encode(["status" => "success", "message" => "Login successful!"]);
                } else {
                    echo json_encode(["status" => "error", "message" => "Your account is not active"]);
                }
            } else {
                echo json_encode(["status" => "error", "message" => "Incorrect password. Please try again"]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "No account found with this email"]);
        }
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
