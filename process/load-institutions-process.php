<?php
header("Content-Type: application/json");

include 'connection.php';

try {
    $rs = Database::search("SELECT * FROM `institutions`");
    $num = $rs -> num_rows;
    if($num > 0){
        $dt = [];
        for ($i = 0; $i < $num; $i++) {
            $row = $rs->fetch_assoc();
            $dt[] = $row;
        }
        echo json_encode(["status" => "success", "results" => $dt]);
    }else{
         echo json_encode(["status" => "error", "message" => "No Institutions Found"]);
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
