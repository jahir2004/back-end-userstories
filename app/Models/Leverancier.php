<?php

namespace App\Models;

use PDO;

class Leverancier
{
    protected $pdo;

    public function __construct()
    {
        $this->pdo = $this->getConnection();
    }

    /**
     * Get database connection using PDO
     */
    protected function getConnection()
    {
        $host = env('DB_HOST', '127.0.0.1');
        $db = env('DB_DATABASE', 'jamin');
        $user = env('DB_USERNAME', 'root');
        $pass = env('DB_PASSWORD', '');
        $charset = 'utf8mb4';

        $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
        
        return new PDO(
            $dsn,
            $user,
            $pass,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    }

    /**
     * USER STORY 1 - Scenario_01
     * Get all active leveranciers with product count
     * Sorted by product count DESC
     */
    public function getOverzicht()
    {
        $query = 'CALL SP_GetLeveranciersOverzicht()';
        $stmt = $this->pdo->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    /**
     * Get single leverancier by ID
     */
    public function getById($id)
    {
        $query = 'SELECT * FROM Leverancier WHERE Id = ? AND IsActief = 1';
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([$id]);
        
        return $stmt->fetch();
    }

    /**
     * Check if leverancier has delivered products
     */
    public function hasProducts($leverancierId)
    {
        $query = 'CALL SP_LeverancierHeeftProducten(?)';
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([$leverancierId]);
        
        $result = $stmt->fetch();
        return $result['ProductCount'] > 0;
    }

    /**
     * Get delivered products by leverancier
     * USER STORY 1 - Scenario_01
     */
    public function getGeleverdeProdukten($leverancierId)
    {
        $query = 'CALL SP_GetGeleverdeProdukten(?)';
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([$leverancierId]);
        
        return $stmt->fetchAll();
    }
}