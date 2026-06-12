<?php
    session_start();
    include '../config.php';

    // roombook
    $roombookrow = $conn->roombook->countDocuments();

    // staff
    $staffrow = $conn->staff->countDocuments();

    // room
    $roomrow = $conn->room->countDocuments();

    //roombook roomtype aggregation
    $roombookGroupResult = $conn->roombook->aggregate([
        ['$group' => ['_id' => '$RoomType', 'count' => ['$sum' => 1]]]
    ]);

    $chartroom1row = 0;
    $chartroom2row = 0;
    $chartroom3row = 0;
    $chartroom4row = 0;
    foreach ($roombookGroupResult as $group) {
        if ($group['_id'] === 'Superior Room') {
            $chartroom1row = $group['count'];
        } elseif ($group['_id'] === 'Deluxe Room') {
            $chartroom2row = $group['count'];
        } elseif ($group['_id'] === 'Guest House') {
            $chartroom3row = $group['count'];
        } elseif ($group['_id'] === 'Single Room') {
            $chartroom4row = $group['count'];
        }
    }
?>
<!-- moriss profit -->
<?php 	
					// Aggregate total payments by date (cout) and sort chronologically
					$profit_by_date = $conn->payment->aggregate([
						['$group' => [
							'_id' => '$cout',
							'total_final' => ['$sum' => '$finaltotal']
						]],
						['$sort' => ['_id' => 1]]
					]);

					$chart_data = '';
					$tot = 0;
					foreach($profit_by_date as $row)
					{
              $chart_data .= "{ date:'".$row["_id"]."', profit:".$row["total_final"]*10/100 ."}, ";
              $tot = $tot + $row["total_final"]*10/100;
					}

					$chart_data = substr($chart_data, 0, -2);
				
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/dashboard.css">
    <!-- chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- morish bar -->
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.css">
    <script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.0/jquery.min.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/raphael/2.1.0/raphael-min.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.min.js"></script>

    <title>BlueBird - Admin </title>
</head>
<body>
   <div class="databox">
        <div class="box roombookbox">
          <h2>Total Booked Room</h1>  
          <h1><?php echo $roombookrow ?> / <?php echo $roomrow ?></h1>
        </div>
        <div class="box guestbox">
        <h2>Total Staff</h1>  
          <h1><?php echo $staffrow ?></h1>
        </div>
        <div class="box profitbox">
        <h2>Profit</h1>  
          <h1><?php echo $tot?> <span>PKR </span></h1>
        </div>
    </div>
    <div class="chartbox">
        <div class="bookroomchart">
            <canvas id="bookroomchart"></canvas>
            <h3 style="text-align: center;margin:10px 0;">Booked Room</h3>
        </div>
        <div class="profitchart" >
            <div id="profitchart"></div>
            <h3 style="text-align: center;margin:10px 0;">Profit</h3>
        </div>
    </div>
</body>



<script>
        const labels = [
          'Superior Room',
          'Deluxe Room',
          'Guest House',
          'Single Room',
        ];
      
        const data = {
          labels: labels,
          datasets: [{
            label: 'My First dataset',
            backgroundColor: [
                'rgba(255, 99, 132, 1)',
                'rgba(255, 159, 64, 1)',
                'rgba(54, 162, 235, 1)',
                'rgba(153, 102, 255, 1)',
            ],
            borderColor: 'black',
            data: [<?php echo $chartroom1row ?>,<?php echo $chartroom2row ?>,<?php echo $chartroom3row ?>,<?php echo $chartroom4row ?>],
          }]
        };
  
        const doughnutchart = {
          type: 'doughnut',
          data: data,
          options: {}
        };
        
      const myChart = new Chart(
      document.getElementById('bookroomchart'),
      doughnutchart);
</script>

<script>
Morris.Bar({
 element : 'profitchart',
 data:[<?php echo $chart_data;?>],
 xkey:'date',
 ykeys:['profit'],
 labels:['Profit'],
 hideHover:'auto',
 stacked:true,
 barColors:[
  'rgba(153, 102, 255, 1)',
 ]
});
</script>

</html>