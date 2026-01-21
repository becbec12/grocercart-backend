<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // Get user's cart items
    public function index(Request $request)
    {
        $user = Auth::user();
        $cartItems = CartItem::where('user_id', $user->id)->get();
    
        
        return response()->json([
            'success' => true,
            'data' => [
                'items' => $cartItems,
                'summary' => [
                    'item_count' => $cartItems->count()
                ]
            ]
        ]);
    }

    // Add item to cart
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'nullable|string|max:100',
            'product_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1|max:100',
            'product_info' => 'nullable|array',
            'price' => 'nullable|numeric|min:0'
        ]);

        $user = Auth::user();
        
        // Check if item already exists in cart
        $existingItem = CartItem::where('user_id', $user->id)
            ->where('product_id', $request->product_id)
            ->first();
        
        if ($existingItem) {
            // Update quantity if item exists
            $existingItem->quantity += $request->quantity;
            $existingItem->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Item quantity updated in cart',
                'data' => $existingItem
            ]);
        }
        
        // Create new cart item
        $cartItem = CartItem::create([
            'user_id' => $user->id,
            'product_id' => $request->product_id,
            'product_name' => $request->product_name,
            'product_info' => $request->product_info,
            'quantity' => $request->quantity,
            'price' => $request->price
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Item added to cart',
            'data' => $cartItem
        ], 201);
    }

    // Update cart item quantity
    public function update(Request $request, $itemId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:100'
        ]);

        $user = Auth::user();
        $cartItem = CartItem::where('id', $itemId)
            ->where('user_id', $user->id)
            ->first();
        
        if (!$cartItem) {
            return response()->json([
                'success' => false,
                'message' => 'Cart item not found'
            ], 404);
        }
        
        $cartItem->quantity = $request->quantity;
        $cartItem->save();
        
        return response()->json([
            'success' => true,
            'message' => 'Cart item updated',
            'data' => $cartItem
        ]);
    }

    // Remove item from cart
    public function remove($itemId)
    {
        $user = Auth::user();
        $cartItem = CartItem::where('id', $itemId)
            ->where('user_id', $user->id)
            ->first();
        
        if (!$cartItem) {
            return response()->json([
                'success' => false,
                'message' => 'Cart item not found'
            ], 404);
        }
        
        $cartItem->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Item removed from cart'
        ]);
    }

    // Clear entire cart
    public function clear()
    {
        $user = Auth::user();
        CartItem::where('user_id', $user->id)->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Cart cleared successfully'
        ]);
    }
}