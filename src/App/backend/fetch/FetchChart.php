<?php

require_once $_SERVER["DOCUMENT_ROOT"] . "/backend/services/ChartInfo.php";


$chartInfo = ChartInfo::GetNBMonthlyUsers();

echo json_encode($chartInfo);
