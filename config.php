<?php

require __DIR__ . '/vendor/autoload.php';

$client = new MongoDB\Client(
    "mongodb://localhost:27017",
    [],
    [
        'typeMap' => [
            'root' => 'array',
            'document' => 'array',
            'array' => 'array',
        ]
    ]
);

$db = $client->HotelEaseDB;
$conn = $db;

function get_mongo_id($id) {
    $id = trim($id);
    if (is_string($id) && preg_match('/^[a-f\d]{24}$/i', $id)) {
        return new MongoDB\BSON\ObjectId($id);
    }
    if (is_numeric($id)) {
        return (int)$id;
    }
    return $id;
}

?>