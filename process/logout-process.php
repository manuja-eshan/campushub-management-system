<?php
session_start();
header("Content-Type: application/json");

try {
    session_destroy();

    // Clear all cookies when they exist
    if (isset($_COOKIE["email"])) {
        setcookie("email", "", time() - 3600, "/");
    }
    if (isset($_COOKIE["password"])) {
        setcookie("password", "", time() - 3600, "/");
    }

    echo json_encode(["status" => "success", "message" => "Logged out successfully!"]);
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
