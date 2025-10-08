<?php

require_once $_SERVER["DOCUMENT_ROOT"] . "/backend/services/ChartInfo.php";

switch ($_GET["type"]) {
    case "year":
        $chartInfo = ChartInfo::GetNewUsersForYear();
        echo json_encode($chartInfo);
        break;
    case "month":
        $chartInfo = ChartInfo::GetNewUsersForMonth($_GET["targetedMonth"]);
        echo json_encode($chartInfo);
        break;

    default:
        break;
}
