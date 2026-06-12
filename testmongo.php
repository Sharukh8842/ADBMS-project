<?php

require __DIR__ . '/vendor/autoload.php';

$client = new MongoDB\Client(
    "mongodb://localhost:27017"
);

$db = $client->HotelEaseDB;

$result = $db->signup->insertOne([
    "Username" => "Maaz",
    "Email" => "maaz@test.com",
    "Password" => "123"
]);

echo "Connected Successfully";

?>