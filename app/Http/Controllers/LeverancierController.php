<?php

namespace App\Http\Controllers;

use App\Models\Leverancier;
use Illuminate\Http\Request;

class LeverancierController extends Controller
{
    protected $leverancier;

    public function __construct()
    {
        $this->leverancier = new Leverancier();
    }

    /**
     * USER STORY 1 - Scenario_01 & Scenario_02
     * Show overview of all leveranciers with product count
     * Sorted by product count DESC
     */
    public function index()
    {
        $leveranciers = $this->leverancier->getOverzicht();

        return view('leverancier.overzicht', [
            'leveranciers' => $leveranciers
        ]);
    }

    /**
     * USER STORY 1 - Scenario_01 & Scenario_02
     * Show delivered products for specific leverancier
     */
    public function showProducts($leverancierId)
    {
        // Get leverancier details
        $leverancier = $this->leverancier->getById($leverancierId);

        if (!$leverancier) {
            abort(404, 'Leverancier niet gevonden');
        }

        // Check if leverancier has delivered products
        $heeftProducten = $this->leverancier->hasProducts($leverancierId);

        if (!$heeftProducten) {
            // Scenario_02: No products delivered
            // Return view with message and redirect after 3 seconds
            return view('leverancier.geen-producten', [
                'leverancier' => $leverancier,
                'heeftProducten' => false
            ]);
        }

        // Scenario_01: Products delivered
        $producten = $this->leverancier->getGeleverdeProdukten($leverancierId);

        return view('leverancier.geleverde-producten', [
            'leverancier' => $leverancier,
            'producten' => $producten,
            'heeftProducten' => true
        ]);
    }
}
