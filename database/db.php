<?php
    function db(): PDO
    {
        $host = "localhost";
        $dbname = "velo_nador";
        $username = "root";
        $password = "Salimos@1234";
        try{
            $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                $username,
                $password
            );

            $pdo->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            return $pdo;
        } catch(PDOException $e) {
            error_log($e->getMessage());

            http_response_code(500);
            exit("Une erreur servenue. Veuillez reessayer plus tard.");
        }
    }
?>