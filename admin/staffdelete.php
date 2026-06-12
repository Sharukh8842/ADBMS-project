<?php

include '../config.php';

$id = $_GET['id'];

$result = $conn->staff->deleteOne(['_id' => get_mongo_id($id)]);

header("Location:staff.php");

?>