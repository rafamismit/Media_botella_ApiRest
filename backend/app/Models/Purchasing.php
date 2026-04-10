<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchasing extends Model
{
    use HasFactory;

    protected $table = 'purchasing';
    protected $fillable = [
        'quantity',
        'price',
        'type',
        'id_product',
        'id_supplier'
    ];

    // Relaciones
    public function product()
    {
        return $this->belongsTo(Product::class, 'id_product');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'id_supplier');
    }

    public function cart()
    {
        return $this->hasMany(Cart::class, 'id_purchasing');
    }
    // Metodos
    public function getAll()
    {
        return Purchasing::with('product')->with('supplier')->get();
    }

    public function showProducts()
    {
        return Purchasing::with([
            'product' => function ($query) {
                $query->select('id', 'name', 'code', 'description', 'img', 'id_category')
                    ->with([
                        'category' => function ($query) {
                            $query->select('id', 'name');
                        }
                    ]);
            }
        ])->get();
    }

    public function shopProduct($id)
    {
        return Purchasing::with([
            'product' => function ($query) {
                $query->select('id', 'name', 'code', 'description', 'img', 'id_category')
                    ->with([
                        'category' => function ($query) {
                            $query->select('id', 'name');
                        }
                    ]);
            }
        ])->where('id', $id)->first();
    }

    public function createPurchasing(Purchasing $obj)
    {
        return $obj->save();
    }

    public function findPurchasing($id)
    {
        return Purchasing::findOrFail($id);
    }

    public function updatePurchasing(Purchasing $obj)
    {
        return $obj->save();
    }

    public function deletePurchasing(Purchasing $obj)
    {
        return $obj->delete();
    }
}
