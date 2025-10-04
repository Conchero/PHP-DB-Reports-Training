<?php

isset($_SERVER["DOCUMENT_ROOT"]) ? $_SERVER["DOCUMENT_ROOT"] = "/var/www/html" : "server root is set";

require_once $_SERVER["DOCUMENT_ROOT"] . "/backend/entities/User.php";
require_once $_SERVER["DOCUMENT_ROOT"] . "/backend/controllers/DatabaseController.php";
require_once $_SERVER["DOCUMENT_ROOT"] . "/backend/controllers/UserController.php";

class UserFixtures
{
    private ?string $pathToFixtureFile;
    private ?UserController $userController;

    function __construct()
    {
        $this->pathToFixtureFile = __DIR__ . "/fixtures_files/utilisateurs_2025.csv";
        $this->userController = new UserController();
    }

    function __destruct()
    {
        $this->pathToFixtureFile = null;
        $this->userController = null;
    }


    public function FillDBFromCSV()
    {
        $parameters = array();
        $row = 0;
        $user = array();
        if (($file = fopen($this->pathToFixtureFile, 'r')) !== FALSE) {
            while (($data = fgetcsv($file, 0, ',', '"', '\\')) !== FALSE) {

                $userParameter = array();
                $num = count($data);
                for ($c = 0; $c < $num; $c++) {
                    if ($row !== 0) {
                        if ($c < count($parameters)) {
                            $userParameter[$parameters[$c]] = $data[$c];
                        }
                    } else {
                        array_push($parameters, $data[$c]);
                    }
                }
                if ($row !== 0) {
                    $format = 'Y-m-d H:i:s';
                    array_push($user, new User($userParameter["email"], $userParameter["password"], DateTimeImmutable::createFromFormat($format, $userParameter["created_at"]), $userParameter["first_name"], $userParameter["last_name"], $userParameter["agency"]));
                }
                $row++;
            }
            fclose($file);

            if (count($user) > 0) {
                $this->userController->PushNewUsersInDatabase($user);
            }
        }
    }


    public function DeleteFixturesFromDB()
    {
        $row = 0;
        $parameters = array();
        $userEmail = array();
        if (($file = fopen($this->pathToFixtureFile, 'r')) !== FALSE) {
            while (($data = fgetcsv($file, 0, ",", '"', "\\")) !== FALSE) {

                for ($i = 0; $i < count($data); $i++) {
                    if ($row !== 0) {
                        if ($parameters[$i] == "email") {
                            array_push($userEmail, $data[$i]);
                        }
                    } else {
                        array_push($parameters, $data[$i]);
                    }
                }
                $row++;
            }
            fclose($file);

            if (count($userEmail) > 0){
                $this->userController->DeleteMultipleUsers($userEmail);
            }
        }
    }
}
