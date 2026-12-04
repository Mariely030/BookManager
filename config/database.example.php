<?php
class Database
{
    private $host = "localhost";
    private $db_name = "dblibreria";
    private $username = "USUARIO";
    private $password = "CONTRASEÑA";
    private $port = "3306";
    public $conn;

    public function conectar()
    {
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host .
                ";port=" . $this->port .
                ";dbname=" . $this->db_name .
                ";charset=utf8mb4",
                $this->username,
                $this->password
            );

            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return $this->conn;
        } catch (PDOException $e) {
            die("Error de conexión a la base de datos.");
        }
    }
}
?>
