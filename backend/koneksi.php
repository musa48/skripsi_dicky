<?php

// $DB_HOST = "localhost";
$DB_HOST = "127.0.0.1";
$DB_USER = "root";
$DB_PASS = "";
$DB_NAME = "db_pos_nasi_caping";

$connect_db = mysqli_connect($DB_HOST,$DB_USER,$DB_PASS,$DB_NAME);
if(!$connect_db){
    die("Koneksi ke database gagal : ".mysqli_connect_error());
}

function jsonResponse($status, $message, $data = null) {
    if (ob_get_length()) ob_clean();
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        "status" => $status,
        "message" => $message,
        "data" => $data
    ]);
    exit;
}

?>