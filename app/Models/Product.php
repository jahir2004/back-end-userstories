<?php

namespace App\Models;

use PDO;

class Product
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
     * Get product by ID
     */
    public function getById($id)
    {
        $query = 'SELECT * FROM Product WHERE Id = ?';
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([$id]);
        
        return $stmt->fetch();
    }

    /**
     * Check if product is active
     * Used for USER STORY 2 - Scenario_02
     */
    public function isActive($productId)
    {
        $query = 'SELECT IsActief FROM Product WHERE Id = ?';
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([$productId]);
        
        $result = $stmt->fetch();
        return $result ? $result['IsActief'] == 1 : false;
    }

    /**
     * Get product with allergies info
     */
    public function getWithAllergies($productId)
    {
        $query = 'SELECT p.*, a.Naam as AllergeenNaam 
                  FROM Product p
                  LEFT JOIN ProductPerAllergeen ppa ON p.Id = ppa.ProductId
                  LEFT JOIN Allergeen a ON ppa.AllergeenId = a.Id
                  WHERE p.Id = ? AND a.IsActief = 1';
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([$productId]);
        
        return $stmt->fetchAll();
    }
}