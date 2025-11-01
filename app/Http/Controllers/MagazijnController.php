<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductPerLeverancier;
use Illuminate\Http\Request;

class MagazijnController extends Controller
{
    /**
     * USER STORY 1 - Overzicht Magazijn Jamin
     * Toon alle producten gesorteerd op barcode
     */
    public function index()
    {
        $producten = Product::with('magazijn')
            ->where('IsActief', 1)
            ->orderBy('Barcode', 'ASC')
            ->get();

        return view('magazijn.index', compact('producten'));
    }

    /**
     * USER STORY 1 - Scenario 1 & 2
     * Toon leveringsinformatie voor specifiek product
     */
    public function leveringinfo($productId)
    {
        $product = Product::with('magazijn')->findOrFail($productId);
        
        // Check voorraad
        $magazijn = $product->magazijn;
        $geenVoorraad = false;
        $eerstVolgendeLevering = null;

        // Scenario 2: Geen voorraad
        if (!$magazijn || $magazijn->AantalAanwezig == 0) {
            $geenVoorraad = true;
            
            $eerstVolgendeLeveringData = ProductPerLeverancier::where('ProductId', $productId)
                ->whereNotNull('DatumEerstVolgendeLevering')
                ->orderBy('DatumEerstVolgendeLevering', 'ASC')
                ->first();
            
            if ($eerstVolgendeLeveringData) {
                $eerstVolgendeLevering = $eerstVolgendeLeveringData->DatumEerstVolgendeLevering->format('d-m-Y');
            }

            return view('magazijn.leveringinfo', compact(
                'product',
                'geenVoorraad',
                'eerstVolgendeLevering'
            ));
        }

        // Scenario 1: Wel voorraad
        $leveringData = ProductPerLeverancier::with('leverancier')
            ->where('ProductId', $productId)
            ->first();

        $leverancier = $leveringData ? $leveringData->leverancier : null;

        $leveringen = ProductPerLeverancier::with('product')
            ->where('ProductId', $productId)
            ->orderBy('DatumLevering', 'ASC')
            ->get();

        return view('magazijn.leveringinfo', compact(
            'product',
            'geenVoorraad',
            'leverancier',
            'leveringen'
        ));
    }
}