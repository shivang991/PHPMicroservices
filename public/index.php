<?php

function dd(mixed $data)
{
    echo "<pre>";
    var_dump($data);
    echo "</pre>";
}

// $servername = "localhost";
// $username = "root";
// $password = "password";
// $database = "test";
// $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
// // set the PDO error mode to exception
// $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
// echo "Connected successfully";
// dd($conn);



$uri = parse_url($_SERVER["REQUEST_URI"])["path"];

// APIs
if (str_starts_with($uri, "/api/test")) {
    echo json_encode(["status" => "success", "message" => "Success from test"]);
    exit();
}
if (str_starts_with($uri, "/api")) {
    echo json_encode(["status" => "success", "message" => "APIs"]);
    exit();
}
