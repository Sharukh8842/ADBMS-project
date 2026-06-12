<?php

include '../config.php';

$result = $conn->roombook->find();
$roombook_record = array();

foreach ($result as $row) {
    $doc = [];
    $doc['id'] = (string)$row['_id'];
    foreach ($row as $k => $v) {
        if ($k !== '_id') {
            $doc[$k] = $v;
        }
    }
    $roombook_record[] = $doc;
}

if(isset($_POST["exportexcel"]))
{
    $filename = "bluebird_roombook_data_".date('Ymd') .".xls";
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=\"$filename\"");
    $show_coloumn = false;
    if(!empty($roombook_record)){
        foreach($roombook_record as $record){
            if(!$show_coloumn){
                echo implode("\t",array_keys($record)) . "\n";
                $show_coloumn = true;
            }
            echo implode("\t", array_values($record)) . "\n";
        }
    }
    exit;
}


?>