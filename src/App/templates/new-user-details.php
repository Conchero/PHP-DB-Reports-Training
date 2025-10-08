<?php
// require_once $_SERVER["DOCUMENT_ROOT"] . "/backend/services/ChartInfo.php";

// ChartInfo::GetNewUsersForMonth($month);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New User Details for <?= $month ?> </title>
</head>
<body>

    <div width="200px" height="200px">
        <input type="hidden" id="month-input" value=<?= $month ?>></input>
        <canvas id="chart-canvas"></canvas>
    </div>

    <script src="../node_modules/chart.js/dist/chart.umd.min.js"></script>
    <script src="../frontend/monthChart.js"></script>
    
</body>
</html>