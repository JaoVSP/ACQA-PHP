<?php
class DatabaseSingleton
{
    private static $instance = null;

    private $connection;
    private $host = "localhost";
    private $dbname = "my_db";
    private $username = "my_user";
    private $password = "123456";

    private function __construct()
    {
        try {
            $this->connection = new PDO(
                "mysql:host=$this->host;dbname=$this->dbname",
                $this->username,
                $this->password,
            );

            $this->connection->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION,
            );
        } catch (PDOException $error) {
            die("Erro na conexão" . $error->getMessage());
        }
    }

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new DatabaseSingleton();
        }

        return self::$instance;
    }

    public function getConnection()
    {
        return $this->connection;
    }
}

?>
