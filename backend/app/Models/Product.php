<?php

namespace App\Models;

use GuzzleHttp\Handler\Proxy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'product';
    protected $fillable = [
        'name',
        'code',
        'description',
        'img',
        'id_category'
    ];

    // Relaciones
    public function category()
    {
        return $this->belongsTo(Category::class, 'id_category');
    }

    public function purchasing()
    {
        return $this->hasMany(Purchasing::class, 'id_product');
    }

    public function orderDetail()
    {
        return $this->hasMany(OrderDetail::class, 'id_product');
    }

    public function cart()
    {
        return $this->hasMany(Cart::class, 'id_product');
    }

    // Metodos
    public function getAll()
    {
        return Product::with('category')->get();
    }

    public function createProduct(Product $obj)
    {
        return $obj->save();
    }

    public function findProduct($id)
    {
        return Product::with('category')->findOrFail($id);
    }

    public function updateProduct(Product $obj)
    {
        return $obj->save();
    }

    public function deleteProduct(Product $obj)
    {
        return $obj->delete();
    }

    public function getImgAttribute($value)
    {
        return url($value);
    }
}
