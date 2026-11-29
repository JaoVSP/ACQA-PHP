<?php

require_once "database.php";

class UserModel
{
    private $conn;

    public function __construct()
    {
        $this->conn = new DatabaseSingleton()::getInstance()->getConnection();
    }

    public function create($name, $email, $password)
    {
        try {
            $sql =
                "INSERT INTO users (name, email, password) VALUES (:name, :email, :password) RETURNING id";
            $stmt = $this->conn->prepare($sql);

            $stmt->execute([
                ":name" => $name,
                ":email" => $email,
                ":password" => $password,
            ]);

            return $stmt->fetch()["id"];
        } catch (PDOException $error) {
            die(
                "<script>alert('Email já está em uso!'); window.history.back();</script>"
            );
        }
    }
    public function getUserById($id)
    {
        try {
            $sql = "SELECT name, email FROM users WHERE id = '$id'";
            $result = $this->conn->query($sql);
            return $result->fetch();
        } catch (PDOException $error) {
            die($error->getMessage());
        }
    }

    public function authenticate($email, $password)
    {
        try {
            $sql = "SELECT * FROM users WHERE email = '$email'";
            $result = $this->conn->query($sql)->fetch();

            if (!password_verify($password, $result["password"])) {
                die(
                    "<script>alert('Senha incorreta!'); window.history.back();</script>"
                );
            }

            unset($result["password"]);
            return $result["id"];
        } catch (PDOException $error) {
            die($error->getMessage());
        }
    }
}

?>
