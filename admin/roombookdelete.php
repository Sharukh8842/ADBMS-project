<?php

include '../config.php';

$id = $_GET['id'];

$result = $conn->roombook->deleteOne(['_id' => get_mongo_id($id)]);

header("Location:roombook.php");

?>