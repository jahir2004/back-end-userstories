<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductAllergeenController extends Controller
{
    /**
     * USER STORY 2 - Scenario 1 & 2
     * Toon allergenen informatie voor specifiek product
     */
    public function show($productId)
    {
        $product = Product::findOrFail($productId);

        // Haal allergenen op, gesorteerd op naam
        $allergenen = $product->allergenen()
            ->where('Allergeen.IsActief', 1)
            ->orderBy('Allergeen.Naam', 'ASC')
            ->get();

        $heeftAllergenen = $allergenen->count() > 0;

        return view('magazijn.allergenen', compact(
            'product',
            'allergenen',
            'heeftAllergenen'
        ));
    }
}