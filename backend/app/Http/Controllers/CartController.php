<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    private $modelCart;

    public function __construct()
    {
        $this->modelCart = new Cart();
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cartProduct = $this->modelCart->getProducts();

        if ($cartProduct->isEmpty()) {

            return response()->json([[
                'message' => 'No se encontraron productos',
                'data' => $cartProduct
            ]], 404);
        }

        return response()->json($cartProduct);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            
            $validate = $request->validate([
                'quantity' => 'required|int|min:1',  
                'id_product' => 'required|int|exists:product,id',
                'id_purchasing' => 'required|int'
            ]);
    
            // Buscar si el producto ya está en el carrito del usuario
            $products = Cart::where('id_product', $validate['id_product'])
                            ->where('id_user', Auth::id())
                            ->first();
    
            if ($products) {
                // Si el producto exite en el carrito solo suma la cantidad
                $products->quantity += $validate['quantity'];
                $products->save();

                return response()->json(['message' => 'success'], 200);

            } else {
                // Si no esta el producto se crea 
                Cart::create([
                    'quantity' => $validate['quantity'],
                    'id_product' => $validate['id_product'],
                    'id_user' => Auth::id(),
                    'id_purchasing' => $validate['id_purchasing']
                ]);

                return response()->json(['message' => 'success'], 201);
            }
    
        } catch (Exception $error) {
        
            return response()->json([
                'message' => 'Error al agregar el producto',
                'error' => $error->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        try {

            $product = $this->modelCart->findProduct($id);

            $this->modelCart->deleteProduct($product);

            return response()->json(['message' => 'success'], 200);

        } catch (Exception $error) {

            return response()->json([
                'message' => 'Error al eliminar el producto',
                'error' => $error->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, int $id) 
    {
        try {

            $validate = $request->validate([
                'quantity' => 'required|int' 
            ]);

            $product = $this->modelCart->findProduct($id);

            $product->quantity = $validate['quantity'];

            $this->modelCart->updateProduct($product);

            return response()->json(['message' => 'success']);

        } catch (Exception $error) {

            return response()->json([
                'message' => 'Error al actualizar el producto',
                'error' => $error->getMessage()
            ], 500);
        }
    }
}
