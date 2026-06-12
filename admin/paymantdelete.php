<?php

include '../config.php';

$id = $_GET['id'];

$result = $conn->payment->deleteOne(['_id' => get_mongo_id($id)]);

header("Location:payment.php");

?>