<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/backend/controllers/UserController.php";

class ChartInfo
{


    public static function GetNBMonthlyUsers()
    {
        $userController = new UserController();
        $startDate = date_create("2025-01");
        $endDate = date_create("now");

        $interval = DateInterval::createFromDateString('1 month');

        $dateRange = new DatePeriod($startDate, $interval, $endDate);

        $monthlyUsers = array();
        $months = ["Janvier", "Fevrier", "Mars", "Avril", "Mai", "Juin", "Juillet", "Aout", "Septembre", "Octobre", "Novembre", "Décembre"];

        $i = 0;
        foreach ($dateRange as $date1) {
            $dateTime = DateTimeImmutable::createFromInterface($date1);

            $arrayEntry = [$months[$i], count($userController->GetMonthlyNewUsers($dateTime))];
            array_push($monthlyUsers,$arrayEntry );
            $i++;
        }

        return $monthlyUsers;
    }
}


