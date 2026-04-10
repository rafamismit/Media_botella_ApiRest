<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Exception;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    private $modelProduct;

    public function __construct()
    {
        $this->modelProduct = new Product();
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $productos = $this->modelProduct->getAll();

        if ($productos->isEmpty()) {

            return response()->json(['message' => 'No hay registros de productos'], 404);
        }

        return response()->json($productos);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {

            $validation = $request->validate([
                'name' => 'required|string|max:150|unique:product',
                'code' => 'required|string|max:20|unique:product,code',
                'description' => 'required|string',
                'img' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
                'id_category' => 'required|int|exists:category,id'
            ]);

            if ($request->hasFile('img')) {
                $image = $request->file('img');
                $imagePath = $image->store('images', 'public'); 
                $path = 'storage/' . $imagePath; 
            } else {
                return response()->json(['error' => 'No se ha proporcionado ninguna imagen'], 400);
            }

            $obj = new Product([
                'name' => $validation['name'],
                'code' => $validation['code'],
                'description' => $validation['description'],
                'img' => $path,
                'id_category' => $validation['id_category']
            ]);

            $this->modelProduct->createProduct($obj);

            return response()->json(['message' => 'success'], 201);
        } catch (Exception $e) {

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {

            $product = $this->modelProduct->findProduct($id);

            return response()->json($product);

        } catch (Exception $e) {

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
        
            $validation = $request->validate([
                'name' => 'required|string|max:150|',
                'code' => 'required|string|max:20|',
                'description' => 'required|string',
                'img' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
                'id_category' => 'required|int|exists:category,id'
            ]);
            
            if ($request->hasFile('img')) {

                $image = $request->file('img');
                $imagePath = $image->store('images', 'public'); 
                $path = 'storage/' . $imagePath; 
            } else {

                return response()->json(['error' => 'No se ha proporcionado ninguna imagen'], 400);
            }

            $product = $this->modelProduct->findProduct($id);

            $product->name = $validation['name'];
            $product->code = $validation['code'];
            $product->description = $validation['description'];
            $product->img = $path;
            $product->id_category = $validation['id_category'];

            $this->modelProduct->updateProduct($product);

            return response()->json(['message' => 'success'], 200);
        } catch (Exception $e) {

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {

            $product = $this->modelProduct->findProduct($id);

            $this->modelProduct->deleteProduct($product);

            return response()->json(['message' => 'success'], 200);
        } catch (Exception $e) {

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
