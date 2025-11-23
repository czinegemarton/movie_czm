<?php
declare(strict_types=1); 



class Database {
    private static ?PDO $pdo = null;

    
    public static function getConnection(): PDO {
        
        if (self::$pdo === null) {
            try {
                
                self::$pdo = new PDO(
                    'mysql:host=localhost;dbname=film_nyilvantarto', 
                    'root', 
                    '', 
                    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION] 
                );

                self::$pdo->setAttribute(PDO::ATTR_AUTOCOMMIT, 1);
            } catch (PDOException $e) {
                
                die("Adatbázis kapcsolat hiba: " . $e->getMessage());
            }
        }

        
        return self::$pdo;
    }
}
