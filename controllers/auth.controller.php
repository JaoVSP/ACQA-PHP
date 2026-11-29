<?php

require_once "../models/factory.model.php";

function setHTTPCookie($id)
{
    setcookie(
        "ACQA_cookie",
        $id,
        time() + 1000 * 60 * 60 * 2,
        "",
        "",
        true,
        false,
    );
}

class AuthController
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = ModelsFactory::create("user_model");
    }

    public function signUp()
    {
        if (isset($_POST["signup"])) {
            $name = htmlspecialchars($_POST["name"]);
            $email = htmlspecialchars($_POST["email"]);
            $password = password_hash($_POST["password"], PASSWORD_BCRYPT);

            $userId = $this->userModel->create($name, $email, $password);
            setHTTPCookie($userId);
            header("Location: dashboard.php");
            exit();
        }
    }

    public function login()
    {
        if (isset($_POST["login"])) {
            $email = htmlspecialchars($_POST["email"]);
            $password = htmlspecialchars($_POST["password"]);

            $userId = $this->userModel->authenticate($email, $password);
            setHTTPCookie($userId);
            header("Location: dashboard.php");
            exit();
        }
    }
}

?>
