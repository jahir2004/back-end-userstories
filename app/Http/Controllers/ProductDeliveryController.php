<?php

namespace App\Http\Controllers;

use App\Models\ProductDelivery;
use App\Models\Leverancier;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductDeliveryController extends Controller
{
    protected $delivery;
    protected $leverancier;
    protected $product;

    public function __construct()
    {
        $this->delivery = new ProductDelivery();
        $this->leverancier = new Leverancier();
        $this->product = new Product();
    }

    /**
     * USER STORY 2 - Scenario_01 & Scenario_02
     * Show delivery form for product
     */
    public function create($leverancierId, $productId)
    {
        $leverancier = $this->leverancier->getById($leverancierId);
        $product = $this->product->getById($productId);

        if (!$leverancier || !$product) {
            abort(404, 'Leverancier of product niet gevonden');
        }

        return view('delivery.create', [
            'leverancier' => $leverancier,
            'product' => $product,
            'leverancierId' => $leverancierId,
            'productId' => $productId
        ]);
    }

    /**
     * USER STORY 2 - Scenario_01 & Scenario_02
     * Store new delivery in database
     */
    
    public function store(Request $request)
    {
        $leverancierId = (int) $request->input('leverancier_id');
        $productId     = (int) $request->input('product_id');
        $aantal        = (int) $request->input('aantal');
        $datumVolgende = $request->input('datum_eerstvolgende');

        try {
            DB::select('CALL SP_AddProductDelivery(?, ?, ?, ?)', [
                $leverancierId, $productId, $aantal, $datumVolgende
            ]);

            // Check if request expects JSON (AJAX)
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'redirectUrl' => route('leverancier.products', $leverancierId)
                ]);
            }

            return redirect()
                ->route('leverancier.products', $leverancierId)
                ->with('success', 'Levering opgeslagen.');
        } catch (\Throwable $e) {
            if (str_contains($e->getMessage(), 'Het product wordt niet meer geproduceerd')) {
                $product = DB::selectOne('SELECT Naam FROM Product WHERE Id = ?', [$productId]);
                $leverancier = DB::selectOne('SELECT Naam FROM Leverancier WHERE Id = ?', [$leverancierId]);

                $friendly = sprintf(
                    'Het product %s van de leverancier %s wordt niet meer geproduceerd',
                    $product?->Naam ?? 'Onbekend product',
                    $leverancier?->Naam ?? 'Onbekende leverancier'
                );

                // Check if request expects JSON (AJAX)
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'type' => 'inactive',
                        'message' => $friendly,
                        'redirectUrl' => route('leverancier.products', $leverancierId)
                    ], 400);
                }

                return response()->view('delivery.error', [
                    'message' => $friendly,
                    'redirectUrl' => route('leverancier.products', $leverancierId),
                    'redirectDelayMs' => 4000,
                ], 500);
            }

            // Check if request expects JSON (AJAX)
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 400);
            }

            return back()->withErrors(['delivery' => $e->getMessage()]);
        }
    }
}
