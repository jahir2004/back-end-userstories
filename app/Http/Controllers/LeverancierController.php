<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class LeverancierController extends Controller
{
    // Alias voor route: leverancier.index
    public function index()
    {
        return $this->overzicht();
    }

    // Overzicht van alle leveranciers
    public function overzicht()
    {
        $leveranciers = collect(DB::select('CALL SP_GetLeveranciersOverzicht()'));
        return view('leverancier.overzicht', compact('leveranciers'));
    }

    // Alias voor route: leverancier.products
    public function showProducts(int $leverancierId)
    {
        return $this->products($leverancierId);
    }

    // Geleverde producten voor één leverancier
    public function products(int $leverancierId)
    {
        $leverancier = DB::selectOne(
            'SELECT Id, Naam, ContactPersoon, LeverancierNummer, Mobiel FROM Leverancier WHERE Id = ?',
            [$leverancierId]
        );
        if (!$leverancier) abort(404, 'Leverancier niet gevonden');

        $heeftProducten = (bool) DB::selectOne('CALL SP_LeverancierHeeftProducten(?)', [$leverancierId])->ProductCount;
        $producten = collect(DB::select('CALL SP_GetGeleverdeProdukten(?)', [$leverancierId]));

        return view('leverancier.geleverde-producten', [
            'leverancier' => (array) $leverancier,
            'producten' => $producten,
            'heeftProducten' => $heeftProducten,
            'leverancierId' => $leverancierId,
        ]);
    }
}