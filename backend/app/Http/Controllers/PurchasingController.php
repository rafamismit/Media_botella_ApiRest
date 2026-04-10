<?php

namespace App\Http\Controllers;

use App\Models\Purchasing;
use Exception;
use Illuminate\Http\Request;

class PurchasingController extends Controller
{
    private $modelPurchasing;

    public function __construct()
    {
        $this->modelPurchasing = new Purchasing();
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $purchasing = $this->modelPurchasing->getAll();

        if ($purchasing->isEmpty()) {

            return response()->json(['message' => 'No hay registros de Compras'], 404);
        }

        return response()->json($purchasing);
    }

    public function indexProducts()
    {
        $products = $this->modelPurchasing->showProducts();

        if ($products->isEmpty()) {

            return response()->json(['message' => 'No hay productos para mostrar'], 404);
        }

        return response()->json($products);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {

            $validation = $request->validate([
                'quantity' => 'required|int',
                'price' => 'required|numeric',
                'type' => 'required|string',
                'id_product' => 'required|int|exists:product,id',
                'id_supplier' => 'required|int|exists:supplier,id'
            ]);

            $purchase = new Purchasing([
                'quantity' => $validation['quantity'],
                'price' => $validation['price'],
                'type' => $validation['type'],
                'id_product' => $validation['id_product'],
                'id_supplier' => $validation['id_supplier']
            ]);

            $this->modelPurchasing->createPurchasing($purchase);

            return response()->json(['message' => 'success'], 201);

        } catch (Exception $error) {

            return response()->json([
                'message' => 'Error al agregar la compra',
                'error' => $error->getMessage()
            ], 500);
        }
    }

    public function getShopProduct($id)
    {
        $product = $this->modelPurchasing->shopProduct($id);

        return response()->json($product);
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {

            $purchase = $this->modelPurchasing->findPurchasing($id);

            return response()->json($purchase);

        } catch (Exception $error) {

            return response()->json([
                'message' => 'Error al encontrar la compra',
                'error' => $error->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {

            $validation = $request->validate([
                'quantity' => 'required|int',
                'price' => 'required|numeric',
                'type' => 'required|string',
            ]);

            $purchase = $this->modelPurchasing->findPurchasing($id);

            $purchase->quantity = $validation['quantity'];
            $purchase->price = $validation['price'];
            $purchase->type = $validation['type'];

            $this->modelPurchasing->updatePurchasing($purchase);

            return response()->json(['message' => 'success'], 200);

        } catch (Exception $error) {

            return response()->json([
                'message' => 'Error al actualizar la compra',
                'error' => $error->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {

            $purchase = $this->modelPurchasing->findPurchasing($id);

            $this->modelPurchasing->deletePurchasing($purchase);

            return response()->json(['message' => 'success'], 200);

        } catch (Exception $error) {

            return response()->json([
                'message' => 'Error al eliminar la compra',
                'error' => $error->getMessage()
            ], 500);
        }
    }
}
