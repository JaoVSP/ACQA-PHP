<?php

require_once "../models/factory.model.php";

class UserController
{
    private $name;

    private $userModel;

    public function __construct()
    {
        $this->userModel = ModelsFactory::create("user_model");
    }

    public function getUser()
    {
        if (isset($_COOKIE["ACQA_cookie"])) {
            $userId = $_COOKIE["ACQA_cookie"];
            $this->name = $this->userModel->getUserById($userId)["name"];

            return $this->name;
        }
    }
}

?>
