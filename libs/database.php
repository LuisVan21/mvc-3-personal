<?php
    
    include_once "config/config.php";
    
    class Database
    {
        
       
        private static $pdo= NULL;
        
        public function __construct(){
        }
        public static function getConnect(){
           $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "employees";
        
            if (self::$pdo == NULL) {
                try {
                    $options = [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    ];
                    self::$pdo = new
                    PDO("mysql:host=$servername; dbname=$dbname" ,$username, $password , $options);
                    self::$pdo->exec("SET NAMES utf8");
                    echo "Connected successfully";
                     }catch (PDOException $e) {
                    echo "Connection failed: " . $e->getMessage();
                    }
                }
        return self::$pdo;
        }
    }