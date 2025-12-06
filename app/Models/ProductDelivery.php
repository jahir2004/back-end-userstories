<?php

namespace App\Models;

use PDO;

class ProductDelivery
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
     * USER STORY 2 - Scenario_01 & Scenario_02
     * Add new product delivery and update magazine stock
     * Throws exception if product is inactive
     */
    public function addDelivery($leverancierId, $productId, $aantal, $datumEerstVolgende)
    {
        try {
            $query = 'CALL SP_AddProductDelivery(?, ?, ?, ?)';
            $stmt = $this->pdo->prepare($query);
            $stmt->execute([$leverancierId, $productId, $aantal, $datumEerstVolgende]);
            
            return [
                'success' => true,
                'message' => 'Zending succesvol toegevoegd'
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Get product details for delivery form
     */
    public function getProductForDelivery($productId, $leverancierId)
    {
        $query = 'CALL SP_GetProductForDelivery(?, ?)';
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([$productId, $leverancierId]);
        
        return $stmt->fetch();
    }

    /**
     * Validate product before delivery
     * USER STORY 2 - Scenario_02
     */
    public function validateProduct($productId)
    {
        $query = 'CALL SP_ValidateProductForDelivery(?)';
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([$productId]);
        
        return $stmt->fetch();
    }

    /**
     * Get latest delivery date for product from leverancier
     */
    public function getLatestDeliveryDate($leverancierId, $productId)
    {
        $query = 'SELECT MAX(DatumLevering) as LatestDate 
                  FROM ProductPerLeverancier 
                  WHERE LeverancierId = ? AND ProductId = ?';
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([$leverancierId, $productId]);
        
        return $stmt->fetch();
    }
}
