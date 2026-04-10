<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Cart;
use App\Models\User;
use App\Models\OrderDetail;
use Exception;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    private $modelOrder;
    private $modelCart;
    private $modelUser;
    private $modelOrderDetail;

    public function __construct()
    {
        $this->modelOrder = new Order();
        $this->modelCart = new Cart();
        $this->modelUser = new User();
        $this->modelOrderDetail = new OrderDetail();
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = $this->modelOrder->getAll();

        if ($orders->isEmpty()) {

            return response()->json(['message' => 'No se encontraron ordenes'], 404);
        }

        return response()->json($orders);
    }


    public function indexUser()
    {
        $orderUser = $this->modelOrder->getUserOrders();

        if ($orderUser->isEmpty()) {

            return response()->json(['message' => 'No se encontraron ordenes'], 404);
        }

        return response()->json($orderUser);
    }

    public function indexDetail($id)
    {
        $order = $this->modelOrderDetail->getProductsDetail($id);

        if ($order->isEmpty()) {

            return response()->json(['message' => 'No hay detalles que mostrar'], 404);
        }

        return response()->json($order); 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            // Obtenemos los productos del Carrito con su precio
            $cartProducts = $this->modelCart->getProductPrice();

            // Usuario logeado
            $IdUser = $this->modelUser->obtenerUserId();

            if ($cartProducts->isEmpty()) {

               return response()->json(['message' => 'Tu carrito esta vacio'], 404);
           }

            // Validar request
            $validation = $request->validate([
                'total' => 'required|numeric',
                'delivery_address' => 'required|string'
            ]);

            $objOrder = new Order([
                'total' => $validation['total'],
                'status' => 'pendiente',
                'delivery_address' => $validation['delivery_address'],
                'id_user' =>  $IdUser
            ]);

            // Crear la orden
            $orden = $this->modelOrder->createOrden($objOrder);

            foreach ($cartProducts as $cart) {
                // Asigna un cero si no hay precio para ese producto
                $price = $cart->purchasing->price;

                if ($price == 0) {

                    return response()->json(['message' => 'No hay precio para este producto'], 404);
                }

                // Insertamos los productos en order_detail
                $objOrderDetail = new OrderDetail([
                    'quantity' => $cart->quantity,
                    'unit_price' => $price,
                    'id_product' => $cart->id_product,
                    'id_order' => $orden->id,
                    'id_purchasing' => $cart->id_purchasing
                ]);

                $this->modelOrderDetail->createDetail($objOrderDetail);
            }

            $this->modelCart->deleteCart($IdUser);

            return response()->json(['message' => 'success'], 201);

        } catch (Exception $error) {

            return response()->json([
                'message' => 'Error al crear la orden',
                'error' => $error->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, string $id)
    {
        try {

            $order = $this->modelOrder->findOrder($id);

            $order->status = $request['status'];

            $this->modelOrder->updateOrder($order);

            /* Si el status se actualiza a entregada, se procede a ejecutar el procedimiento
               almacenado para restar del stock la venta realizada */
            if ($order->status == 'entregada') {

                // Llamamos al procedimiento almacenado
                $this->modelOrder->updateStock($id);
            }

            return response()->json(['message' => 'success'], 200);

        } catch (Exception $error) {

            return response()->json([
                'message' => 'Error al actualizar la orden',
                'error' => $error->getMessage()
            ], 500);
        }
    }
}
