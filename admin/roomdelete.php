<?php

include '../config.php';

$id = $_GET['id'];

$result = $conn->room->deleteOne(['_id' => get_mongo_id($id)]);

header("Location:room.php");

?>