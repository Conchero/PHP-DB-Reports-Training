<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/backend/controllers/UserController.php";

class ChartInfo
{


    public static function GetNewUsersForYear()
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
            array_push($monthlyUsers, $arrayEntry);
            $i++;
        }

        $userController = null;

        return $monthlyUsers;
    }



    public static function GetNewUsersForMonth(string $_month)
    {
        $months = ["Janvier", "Fevrier", "Mars", "Avril", "Mai", "Juin", "Juillet", "Aout", "Septembre", "Octobre", "Novembre", "Décembre"];
        $userController = new UserController();

        if (in_array(strtolower($_month), array_map(fn($value): string => strtolower($value), $months))) {
            $monthIndex = array_search(strtolower($_month), array_map(fn($value): string => strtolower($value), $months)) + 1;
            $dateTime = DateTimeImmutable::createFromFormat("Y-m", "2025-{$monthIndex}");
            $userArray = array_reverse($userController->GetMonthlyNewUsers($dateTime));

            $currentDate = DateTimeImmutable::createFromFormat("Y-m-d", "0000-00-00");
            $dailyUsers = array();

            $tmpUsers = array();
            for ($i = 0; $i < count($userArray); $i++) {
                $createdAt = DateTimeImmutable::createFromFormat("Y-m-d", $userArray[$i]["created_at"]);
                array_push($tmpUsers, $userArray[$i]);
                if ($createdAt->format("d") !== $currentDate->format("d")) {
                
                    array_push($dailyUsers, [$createdAt->format("d"), count($tmpUsers)]);

                    $tmpUsers = array();
                    $currentDate = $createdAt;
                }
            }

            return $dailyUsers;
        }

        $userController = null;
    }
}
