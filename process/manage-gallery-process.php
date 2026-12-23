<?php
header("Content-Type: application/json");

include 'connection.php';

//Allow Image Extension
$allowed_image_extensions = "image/jpeg";

try {
    if (empty($_FILES["galleryImage"])) {
        echo json_encode(["status" => "error", "message" => "Please upload an image"]);
    } else if ($_FILES["galleryImage"]["type"] != $allowed_image_extensions) {
        echo json_encode(["status" => "error", "message" => "Only JPEG images are allowed"]);
    } else {
        $path = "../assets/Gallery/" . uniqid() . ".jpeg";
        move_uploaded_file($_FILES["galleryImage"]["tmp_name"], $path);

        Database::iud("INSERT INTO `gallery`(`path`) VALUES('" . $path . "')");
        echo json_encode(["status" => "success", "message" => "Image uploaded successfully"]);
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
