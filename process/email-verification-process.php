<?Php
header("Content-Type: application/json");

include 'connection.php';

$verificationCode = $_POST["verificationCode"];

try {
    if (empty($verificationCode)) {
        echo json_encode(["status" => "error", "message" => "Please Enter Verification Code"]);
    } else {
        $sq = Database::search("SELECT * FROM `users` WHERE `verification_code`='" . $verificationCode . "'");
        if ($sq->num_rows == 1) {
            Database::iud("UPDATE `users` SET `status_id`='1' WHERE `verification_code`='" . $verificationCode . "'");
            Database::iud("UPDATE `users` SET `verification_code` = NULL WHERE `verification_code` = '" . $verificationCode . "'");
            echo json_encode(["status" => "success", "message" => "Email Verified Successfully!"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Invalid Verification Code"]);
        }
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
