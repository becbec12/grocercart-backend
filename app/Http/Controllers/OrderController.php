<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // Create order from cart
    public function checkout(Request $request)
    {
        $request->validate([
            'store_place_id' => 'required|string',
            'store_name' => 'required|string|max:255',
            'store_address' => 'required|string',
            'store_latitude' => 'required|numeric',
            'store_longitude' => 'required|numeric'
        ]);

        $user = Auth::user();
        
        // Get user's cart items
        $cartItems = CartItem::where('user_id', $user->id)->get();
        
        if ($cartItems->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Cart is empty'
            ], 400);
        }
        
        $orderItems = [];
        
        foreach ($cartItems as $item) {
            $itemPrice = $item->price ?? 0;
            
            $orderItems[] = [
                'product_id' => $item->product_id,
                'product_name' => $item->product_name,
                'quantity' => $item->quantity,
                'price' => $itemPrice,
                'product_info' => $item->product_info
            ];
        }
        
        // Create order
        $order = Order::create([
            'user_id' => $user->id,
            'store_place_id' => $request->store_place_id,
            'store_name' => $request->store_name,
            'store_address' => $request->store_address,
            'store_latitude' => $request->store_latitude,
            'store_longitude' => $request->store_longitude,
            'order_items' => $orderItems,
            'status' => 'confirmed'
        ]);
        
        // Clear the cart after successful order
        CartItem::where('user_id', $user->id)->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Order placed successfully',
            'data' => $order
        ], 201);
    }

    // Get order details
    public function show($id)
    {
        $user = Auth::user();
        $order = Order::where('id', $id)
            ->where('user_id', $user->id)
            ->first();
        
        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found'
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'data' => $order
        ]);
    }

    // Get user's order history
    public function index()
    {
        $user = Auth::user();
        $orders = Order::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();
        
        return response()->json([
            'success' => true,
            'data' => $orders
        ]);
    }

    public function cancel($id)
{
    $order = Order::where('id', $id)
        ->where('user_id', auth()->id())
        ->first();

    if (!$order) {
        return response()->json([
            'success' => false,
            'message' => 'Order not found'
        ], 404);
    }

    // Only allow cancel if confirmed
    if ($order->status !== 'confirmed') {
        return response()->json([
            'success' => false,
            'message' => 'Order cannot be cancelled'
        ], 400);
    }

    $order->status = 'cancelled';
    $order->save();

    return response()->json([
        'success' => true,
        'message' => 'Order cancelled successfully'
    ]);
}


    
}