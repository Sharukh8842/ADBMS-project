<?php

include '../config.php';

$id = $_GET['id'];

$row = $conn->roombook->findOne(['_id' => get_mongo_id($id)]);
if ($row) {
	$Name = $row['Name'];
    $Email = $row['Email'];
    $Country = $row['Country'];
    $Phone = $row['Phone'];
    $RoomType = $row['RoomType'];
    $Bed = $row['Bed'];
    $NoofRoom = $row['NoofRoom'];
    $Meal = $row['Meal'];
    $cin = $row['cin'];
    $cout = $row['cout'];
    $noofday = $row['nodays'];
    $stat = $row['stat'];
} else {
    header("Location:roombook.php");
    exit;
}


if($stat == "NotConfirm")
{
    $st = "Confirm";

    $result = $conn->roombook->updateOne(
        ['_id' => get_mongo_id($id)],
        ['$set' => ['stat' => $st]]
    );

    if($result){

        $room_doc = $conn->room->findOne(['type' => $RoomType]);
        $type_of_room = $room_doc && isset($room_doc['price']) ? (double)$room_doc['price'] : 1000;
        
        
        if($Bed=="Single")
        {
            $type_of_bed = $type_of_room * 1/100;
        }
        else if($Bed=="Double")
        {
            $type_of_bed = $type_of_room * 2/100;
        }
        else if($Bed=="Triple")
        {
            $type_of_bed = $type_of_room * 3/100;
        }
        else if($Bed=="Quad")
        {
            $type_of_bed = $type_of_room * 4/100;
        }
        else if($Bed=="None")
        {
            $type_of_bed = $type_of_room * 0/100;
        }

        if($Meal=="Room only")
        {
            $type_of_meal=$type_of_bed * 0;
        }
        else if($Meal=="Breakfast")
        {
            $type_of_meal=$type_of_bed * 2;
        }
        else if($Meal=="Half Board")
        {
            $type_of_meal=$type_of_bed * 3;
        }
        else if($Meal=="Full Board")
        {
            $type_of_meal=$type_of_bed * 4;
        }
                                                            
        $ttot = $type_of_room *  $noofday * $NoofRoom;
        $mepr = $type_of_meal *  $noofday;
        $btot = $type_of_bed * $noofday;

        $fintot = $ttot + $mepr + $btot;

        $conn->payment->insertOne([
            '_id' => get_mongo_id($id),
            'Name' => $Name,
            'Email' => $Email,
            'RoomType' => $RoomType,
            'Bed' => $Bed,
            'NoofRoom' => $NoofRoom,
            'cin' => $cin,
            'cout' => $cout,
            'noofdays' => $noofday,
            'roomtotal' => (double)$ttot,
            'bedtotal' => (double)$btot,
            'meal' => $Meal,
            'mealtotal' => (double)$mepr,
            'finaltotal' => (double)$fintot
        ]);

        header("Location:roombook.php");
    }
}

?>