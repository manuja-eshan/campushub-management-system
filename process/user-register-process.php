<?php
header("Content-Type: application/json");

include 'connection.php';

include("../library/Exception.php");
include("../library/PHPMailer.php");
include("../library/SMTP.php");

use PHPMailer\PHPMailer\PHPMailer;

$firstName = $_POST["firstName"];
$lastName = $_POST["lastName"];
$email = $_POST["email"];
$mobile = $_POST["mobile"];
$institution = $_POST["institution"];
$password = $_POST["password"];
$confirmPassword = $_POST["confirmPassword"];

//password hashing
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

//set date
$dt = new DateTime();
$tz = new DateTimeZone("Asia/Colombo");
$dt->setTimezone($tz);
$date = $dt->format("Y-m-d H:i:s");

//generate verification code
$verificationCode = rand(1000, 9999);

//set status
$status_id = 2; // Adding Deactive status when registering a user

try {
    if (empty($firstName)) {
        echo json_encode(["status" => "error", "message" => "Please Enter First Name"]);
    } elseif (strlen($firstName) < 3) {
        echo json_encode(["status" => "error", "message" => "First Name must be at least 3 characters long"]);
    } elseif (!is_string($firstName)) {
        echo json_encode(["status" => "error", "message" => "First Name must be a string"]);
    } elseif (empty($lastName)) {
        echo json_encode(["status" => "error", "message" => "Please Enter Last Name"]);
    } elseif (strlen($lastName) < 3) {
        echo json_encode(["status" => "error", "message" => "Last Name must be at least 3 characters long"]);
    } elseif (!is_string($lastName)) {
        echo json_encode(["status" => "error", "message" => "Last Name must be a string"]);
    } else if (empty($email)) {
        echo json_encode(["status" => "error", "message" => "Please Enter Email"]);
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["status" => "error", "message" => "Invalid Email Address"]);
    } elseif (empty($mobile)) {
        echo json_encode(["status" => "error", "message" => "Please Enter Mobile Number"]);
    } elseif (strlen($mobile) < 10) {
        echo json_encode(["status" => "error", "message" => "Invalid Mobile Number. Please enter a 10-digit number"]);
    } elseif ($institution == 0) {
        echo json_encode(["status" => "error", "message" => "Please Select Institution"]);
    } elseif (empty($password)) {
        echo json_encode(["status" => "error", "message" => "Please Enter Password"]);
    } elseif (empty($confirmPassword)) {
        echo json_encode(["status" => "error", "message" => "Please Re-enter Password"]);
    } elseif ($password !== $confirmPassword) {
        echo json_encode(["status" => "error", "message" => "Passwords do not match"]);
    } elseif (strlen($password) < 8) {
        echo json_encode(["status" => "error", "message" => "Password must be at least 8 characters long"]);
    } else if (strlen($password) > 16) {
        echo json_encode(["status" => "error", "message" => "Password is too long. Please use between 8 and 15 characters"]);
    } else {
        $sq = Database::search("SELECT * FROM `users` WHERE `email` = '" . $email . "'");
        $num = $sq->num_rows;
        if ($num > 0) {
            echo json_encode(["status" => "error", "message" => "Email already exists"]);
        } else {
            $mail = new PHPMailer;
            $mail->IsSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'shanukavishwajith0@gmail.com';
            $mail->Password = 'ciapwsgoynmykrda';
            $mail->SMTPSecure = 'ssl';
            $mail->Port = 465;
            $mail->setFrom('shanukavishwajith0@gmail.com', 'campusHub');
            $mail->addReplyTo($email);
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = "Email Verification = campusHub";
            $encodedEmail = urlencode($email);
            $bodyContent = <<<HTML
<div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; border: 1px solid #ddd; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
    <div style="background-color: #198754; padding: 20px; text-align: center; color: #ffffff;">
        <h1 style="margin: 0;">Welcome to CampusHub!</h1>
    </div>
    <div style="padding: 30px; text-align: center;">
        <h2 style="color: #333;">Email Verification</h2>
        <p style="font-size: 16px; color: #555; text-align: left;">Hello,</p>
        <p style="font-size: 16px; color: #555; text-align: left;">Thank you for registering with <strong>CampusHub</strong>. Please use the following verification code to complete your registration:</p>
        
        <div style="margin: 30px 0;">
            <span style="display: inline-block; font-size: 40px; font-weight: bold; color: #198754; background: #e8f5e9; padding: 15px 30px; border-radius: 5px; letter-spacing: 8px; border: 2px dashed #198754;">
                {$verificationCode}
            </span>
        </div>

        <p style="font-size: 14px; color: #888;">If you did not request this verification, please ignore this email.</p>
    </div>
    <div style="background-color: #f4f4f4; padding: 15px; text-align: center; font-size: 12px; color: #888;">
        <p>&copy; 2026 CampusHub. All rights reserved.</p>
    </div>
</div>
HTML;
            $mail->Body = $bodyContent;

            if (!$mail->send()) {
                echo json_encode(["status" => "error", "message" => $mail->ErrorInfo]);
            } else {
                Database::iud("INSERT INTO `users`(`fname`,`lname`,`email`,`mobile`,`password`,`verification_code`,`institutions_id`,`created_at`,`status_id`)
            VALUES('" . $firstName . "','" . $lastName . "','" . $email . "','" . $mobile . "','" . $hashedPassword . "','" . $verificationCode . "','" . $institution . "','" . $date . "','" . $status_id . "')");
                echo json_encode(["status" => "success", "message" => "Check your email for the verification code"]);
            }
        }
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
