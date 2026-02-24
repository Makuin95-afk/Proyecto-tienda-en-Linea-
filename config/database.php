<?php

class Database {


    private $hostname = "localhost"
    private $database = "tienda_online"
    private $username = "root"
    private $password = "1234"
    private $charset = "utf8"

    function conectar() 
    {
       try{ $conexion = "mysql:host=" . $this->hostname . "; dbname=" . $this->database . "; charset" $this->charset; 
            $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => FALSE
        ];

        $PDO = new PDO($conexion, $this->$username, $this->$password, $options);
        return $PDO; 
    

        } catch(PDOEcxeption $e){

        echo 'error conexion: ' . $e->getMessage(); 
        exit;

    }
}

?>
