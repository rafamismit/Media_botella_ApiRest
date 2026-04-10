<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    use HasFactory;

    protected $table = 'order_detail';
    protected $fillable = [
        'quantity',
        'unit_price',
        'id_product',
        'id_order',
        'id_purchasing'
    ];

    // Relaciones
    public function product()
    {
        return $this->belongsTo(Product::class, 'id_product');
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'id_order');
    }
    
    public function purchasing()
    {
        return $this->belongsTo(Purchasing::class, 'id_purchasing');
    }

    // Metodos
    public function createDetail(OrderDetail $obj)
    {
        return $obj->save();
    }

    public function getProductsDetail($id)
    {
        return OrderDetail::where('id_order', $id)
                ->with([
                    'product' => function ($query) {
                        $query->select('id', 'name', 'code', 'id_category');
                    }
                ])->get();  
    }
}
