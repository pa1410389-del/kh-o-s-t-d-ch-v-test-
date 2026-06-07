<?php
// config/database.php

class Database {
    private static $connection = null;

    public static function getConnection() {
        if (self::$connection === null) {
            $serverName = "AAAAAAHHH\\SQLEXPRESS"; // Hoặc "AAAAAAHHH\\SQLEXPRESS"
            $databaseName = "SurveySystemU";
            
            try {
                // Kết nối Windows Authentication
                $dsn = "sqlsrv:Server=$serverName;Database=$databaseName;Encrypt=true;TrustServerCertificate=true";
                
                // SQL Server Windows Auth qua PDO không cần username/password hoặc truyền null
                self::$connection = new PDO($dsn, null, null, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::SQLSRV_ATTR_ENCODING => PDO::SQLSRV_ENCODING_UTF8,
                    PDO::SQLSRV_ATTR_FETCHES_NUMERIC_TYPE => true
                ]);
            } catch (PDOException $e) {
                die("Kết nối cơ sở dữ liệu thất bại: " . $e->getMessage());
            }
        }
        return self::$connection;
    }
}
