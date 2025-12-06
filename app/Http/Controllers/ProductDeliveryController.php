<?php

namespace App\Http\Controllers;

use App\Models\ProductDelivery;
use App\Models\Leverancier;
use App\Models\Product;
use Illuminate\Http\Request;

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
        $validated = $request->validate([
            'leverancier_id' => 'required|integer',
            'product_id' => 'required|integer',
            'aantal' => 'required|integer|min:1',
            'datum_eerstvolgende' => 'required|date'
        ]);

        $leverancierId = $validated['leverancier_id'];
        $productId = $validated['product_id'];
        $aantal = $validated['aantal'];
        $datumEerstVolgende = $validated['datum_eerstvolgende'];

        try {
            // Validate product is active (Scenario_02 check)
            $product = $this->product->getById($productId);
            
            if (!$product || $product['IsActief'] == 0) {
                // Product is inactive - Scenario_02
                return response()->json([
                    'success' => false,
                    'message' => 'Het product ' . $product['Naam'] . ' wordt niet meer geproduceerd',
                    'type' => 'inactive'
                ], 400);
            }

            // Add delivery - Scenario_01
            $result = $this->delivery->addDelivery($leverancierId, $productId, $aantal, $datumEerstVolgende);

            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'message' => 'Zending succesvol toegevoegd',
                    'redirectUrl' => route('leverancier.products', $leverancierId)
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => $result['message']
                ], 400);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Fout bij het opslaan van de zending: ' . $e->getMessage()
            ], 500);
        }
    }
}
