<?php
session_start();
header("Content-Type: application/json");

try {
    if (isset($_SESSION["admin"])) {
        $_SESSION["admin"] = null;
        session_destroy();
        echo json_encode(["status" => "success", "message" => "Logout successful!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Not session found"]);
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
