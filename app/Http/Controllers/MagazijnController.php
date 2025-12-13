<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class MagazijnController extends Controller
{
    /**
     * USER STORY 1 - Overzicht Magazijn Jamin
     * Toon alle producten gesorteerd op barcode
     */
    public function index()
    {
        // Use PDO/SQL instead of Eloquent relations
        $pdo = DB::connection()->getPdo();
        $sql = 'SELECT 
                    p.Id,
                    p.Naam,
                    p.Barcode,
                    m.VerpakkingsEenheid,
                    m.AantalAanwezig
                FROM Product p
                LEFT JOIN Magazijn m ON m.ProductId = p.Id
                WHERE p.IsActief = 1
                ORDER BY p.Barcode ASC';

        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $producten = collect($stmt->fetchAll());

        return view('magazijn.index', compact('producten'));
    }

    /**
     * USER STORY 1 - Scenario 1 & 2
     * Toon leveringsinformatie voor specifiek product
     */
    public function leveringinfo($productId)
    {
        // Use PDO-only queries (no Eloquent)
        $pdo = DB::connection()->getPdo();

        // Fetch product + magazijn info
        $stmt = $pdo->prepare('SELECT 
                                    p.Id,
                                    p.Naam,
                                    p.Barcode,
                                    m.AantalAanwezig
                                FROM Product p
                                LEFT JOIN Magazijn m ON m.ProductId = p.Id
                                WHERE p.Id = ?');
        $stmt->execute([$productId]);
        $product = $stmt->fetch();

        if (!$product) {
            abort(404);
        }

        $geenVoorraad = !isset($product['AantalAanwezig']) || (int)$product['AantalAanwezig'] === 0;
        $eerstVolgendeLevering = null;
        $leverancier = null;
        $leveringen = collect();

        if ($geenVoorraad) {
            // Earliest next delivery date
            $stmt = $pdo->prepare('SELECT DatumEerstVolgendeLevering 
                                   FROM ProductPerLeverancier 
                                   WHERE ProductId = ? AND DatumEerstVolgendeLevering IS NOT NULL 
                                   ORDER BY DatumEerstVolgendeLevering ASC 
                                   LIMIT 1');
            $stmt->execute([$productId]);
            $row = $stmt->fetch();
            if ($row && $row['DatumEerstVolgendeLevering']) {
                $eerstVolgendeLevering = date('d-m-Y', strtotime($row['DatumEerstVolgendeLevering']));
            }

            return view('magazijn.leveringinfo', compact('product', 'geenVoorraad', 'eerstVolgendeLevering'));
        }

        // Latest supplier info for this product
        $stmt = $pdo->prepare('SELECT 
                                    l.Id,
                                    l.Naam,
                                    l.ContactPersoon,
                                    l.LeverancierNummer,
                                    l.Mobiel
                                FROM ProductPerLeverancier ppl
                                INNER JOIN Leverancier l ON l.Id = ppl.LeverancierId
                                WHERE ppl.ProductId = ?
                                ORDER BY ppl.DatumLevering DESC
                                LIMIT 1');
        $stmt->execute([$productId]);
        $leverancier = $stmt->fetch();

        // All deliveries for this product
        $stmt = $pdo->prepare('SELECT 
                                    p.Naam AS ProductNaam,
                                    ppl.DatumLevering,
                                    ppl.Aantal,
                                    ppl.DatumEerstVolgendeLevering
                                FROM ProductPerLeverancier ppl
                                INNER JOIN Product p ON p.Id = ppl.ProductId
                                WHERE ppl.ProductId = ?
                                ORDER BY ppl.DatumLevering ASC');
        $stmt->execute([$productId]);
        $leveringen = collect($stmt->fetchAll());

        return view('magazijn.leveringinfo', compact('product', 'geenVoorraad', 'leverancier', 'leveringen'));
    }
}