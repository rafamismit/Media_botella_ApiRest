<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Cart extends Model
{
    use HasFactory;

    protected $table = 'cart';
    protected $fillable = [
        'quantity',
        'id_user',
        'id_product',
        'id_purchasing'
    ];

    // Relaciones
    public function product()
    {
        return $this->belongsTo(Product::class, 'id_product');
    }

    public function purchasing()
    {
        return $this->belongsTo(Purchasing::class, 'id_purchasing');
    }

    // Metodos CRUD
    public function getProducts()
    {
        return Cart::where('id_user', Auth::id())
                ->with([
                    'product' => function ($query) {
                        $query->select('id', 'name', 'code', 'img', 'id_category')
                        ->with([
                            'category' => function ($query) {
                                $query->select('id', 'name');
                            }
                        ]);
                    }
                ])
                ->with([
                    'purchasing' => function ($query) {
                        $query->select('id', 'id_product', 'quantity', 'price');
                    }
                ])
                ->get();
    }

    public function getProductPrice()
    {
        return Cart::where('id_user', Auth::id())
            ->with([
                'purchasing' => function ($query) {
                    $query->select('id', 'id_product', 'price');
                }
            ])->get();
    }

    public function findProduct($id)
    {
        return Cart::where('id_purchasing', $id)->where('id_user', Auth::id())->first();
    }

    

    public function deleteProduct(Cart $obj)
    {
        return $obj->delete();
    }

    public function deleteCart($id)
    {
        return self::where('id_user', $id)->delete();
    }

    public function updateProduct(Cart $obj)
    {
        return $obj->save();
    }
}
