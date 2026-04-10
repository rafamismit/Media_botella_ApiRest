<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Order extends Model
{
    use HasFactory;

    protected $table = 'order';
    protected $fillable = [
        'total',
        'status',
        'delivery_address',
        'id_user'
    ];

    // Relaciones
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function order_detail()
    {
        return $this->hasMany(OrderDetail::class, 'id_order');
    }

    // Metodos
    public function getAll()
    {
        return Order::with([
                        'user' => function ($query) {
                            $query->select('id', 'name', 'phone', 'email');
                        }
                    ])->get();

        
    }

    public function getUserOrders()
    {
        return Order::where('id_user', Auth::id())->get();
    }


    public function createOrden(Order $obj)
    {
        $obj->save();
        return $obj;
    }

    public function findOrder($id)
    {
        return Order::findOrFail($id);
    }

    public function updateOrder(Order $obj)
    {
        return $obj->save();
    }

    public function updateStock($id)
    {
        // Procedimiento almacenado para ajustar el stock de los productos
        $orderDetails = OrderDetail::where('id_order', $id)->get();

        foreach ($orderDetails as $detail) {

            $purchasing = Purchasing::where('id_product', $detail->id_product)->first();

            if ($purchasing) {
                $purchasing->quantity -= $detail->quantity;
                $purchasing->save();
            }
        }
    }
}
