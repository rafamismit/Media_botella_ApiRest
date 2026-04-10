<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Exception;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    protected $modelCategory;

    public function __construct()
    {
        $this->modelCategory = new Category();
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = $this->modelCategory->getAll();

        if ($categories->isEmpty()) {
            
            return response()->json(['message' => 'No hay resgistros'], 404);
        }

        return response()->json($categories);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {

            $validation = $request->validate([
                'name' => 'required|string'
            ]);

            $obj = new Category([
                'name' => $validation['name']
            ]);

            $this->modelCategory->createCategory($obj);

            return response()->json(['message' =>'success'], 201);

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

            $category = $this->modelCategory->findCategory($id);

            return response()->json($category);

        } catch (Exception $e) {

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validation = $request->validate([
            'name' => 'required|string'
        ]);

        try {

            $category = $this->modelCategory->findCategory($id);

            $category->name = $validation['name'];

            $this->modelCategory->updateCategory($category);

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

            $category = $this->modelCategory->findCategory($id);

            $this->modelCategory->deleteCategory($category);

            return response()->json(['message' => 'success'], 200);

        } catch (Exception $e) {

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
