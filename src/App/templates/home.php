<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/backend/services/ChartInfo.php";

echo json_encode([ChartInfo::GetNBMonthlyUsers()]);

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Welcome Home</h1>

    <div width="200px" height="200px">

        <canvas id="chart-canvas"></canvas>
    </div>
    <script src="../node_modules/chart.js/dist/chart.umd.min.js"></script>
    <script src="../frontend/chart.js"></script>
</body>

</html>