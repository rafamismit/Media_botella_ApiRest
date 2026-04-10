<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Exception;
use Illuminate\Http\Client\ResponseSequence;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    private $modelSupplier;

    public function __construct()
    {
        $this->modelSupplier = new Supplier();
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $supplier = $this->modelSupplier->getAll();

        if ($supplier->isEmpty()) {

            return response()->json(['message' => 'No hay registros'], 404);
        }

        return response()->json($supplier);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            
            $validation = $request->validate([
                'name' => 'required|string|unique:supplier,name',
                'address' => 'required|string',
                'phone' => 'required|string'
            ]);

            $supplier = new Supplier([
                'name' => $validation['name'],
                'address' => $validation['address'],
                'phone' => $validation['phone']
            ]);

            $this->modelSupplier->createSupplier($supplier);

            return response()->json(['message' => 'success'], 201);

        } catch (Exception $e) {
            
            return response()->json(['error' => $e->getMessage()]);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {

            $supplier = $this->modelSupplier->findSupplier($id);

            return response()->json($supplier);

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
            'name' => 'required|string',
            'address' => 'required|string',
            'phone' => 'required|string'
        ]);

        try {

            $supplier = $this->modelSupplier->findSupplier($id);

            $supplier->name = $validation['name'];
            $supplier->address = $validation['address'];
            $supplier->phone = $validation['phone'];

            $this->modelSupplier->updateSupplier($supplier);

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

            $supplier = $this->modelSupplier->findSupplier($id);

            $this->modelSupplier->deleteSupplier($supplier);

            return response()->json(['message' => 'success'], 200);

        } catch (Exception $e) {

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
