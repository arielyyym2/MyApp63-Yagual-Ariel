<?php
//cprregir la conexion si no es igual mysql con postgre
class Conexion{
    public function conectar(){
        $host = "localhost";
        $port = "3307";
        $dbname = "Personal";
        $user = "root";
        $password = "";

        try {
            $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname", $user, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $pdo;
        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }

    }

}

?>