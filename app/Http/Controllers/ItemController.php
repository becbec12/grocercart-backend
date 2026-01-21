<?php

namespace App\Http\Controllers;

use App\Models\ShoppingList;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ItemController extends Controller
{
    // Get items in a shopping list
    public function index($listId)
    {
        $user = Auth::user();
        $shoppingList = ShoppingList::where('id', $listId)
            ->where('user_id', $user->id)
            ->first();
        
        if (!$shoppingList) {
            return response()->json([
                'success' => false,
                'message' => 'Shopping list not found'
            ], 404);
        }
        
        $items = $shoppingList->items()->get();
        
        return response()->json([
            'success' => true,
            'data' => $items
        ]);
    }

    // Add item to shopping list
    public function store(Request $request, $listId)
    {
        $user = Auth::user();
        $shoppingList = ShoppingList::where('id', $listId)
            ->where('user_id', $user->id)
            ->first();
        
        if (!$shoppingList) {
            return response()->json([
                'success' => false,
                'message' => 'Shopping list not found'
            ], 404);
        }
        
        $request->validate([
            'item_name' => 'required|string|max:255',
            'quantity' => 'integer|min:1|max:100'
        ]);

        $item = $shoppingList->items()->create([
            'item_name' => $request->item_name,
            'quantity' => $request->quantity ?? 1,
            'purchased' => false
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Item added to shopping list',
            'data' => $item
        ], 201);
    }

    // Update item (mark as purchased)
    public function update(Request $request, $listId, $itemId)
    {
        $user = Auth::user();
        $shoppingList = ShoppingList::where('id', $listId)
            ->where('user_id', $user->id)
            ->first();
        
        if (!$shoppingList) {
            return response()->json([
                'success' => false,
                'message' => 'Shopping list not found'
            ], 404);
        }
        
        $item = Item::where('id', $itemId)
            ->where('list_id', $shoppingList->id)
            ->first();
        
        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Item not found'
            ], 404);
        }
        
        $request->validate([
            'purchased' => 'sometimes|boolean',
            'quantity' => 'sometimes|integer|min:1'
        ]);

        $item->update($request->only(['purchased', 'quantity']));
        
        return response()->json([
            'success' => true,
            'message' => 'Item updated',
            'data' => $item
        ]);
    }

    // Remove item from shopping list
    public function destroy($listId, $itemId)
    {
        $user = Auth::user();
        $shoppingList = ShoppingList::where('id', $listId)
            ->where('user_id', $user->id)
            ->first();
        
        if (!$shoppingList) {
            return response()->json([
                'success' => false,
                'message' => 'Shopping list not found'
            ], 404);
        }
        
        $item = Item::where('id', $itemId)
            ->where('list_id', $shoppingList->id)
            ->first();
        
        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Item not found'
            ], 404);
        }
        
        $item->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Item removed'
        ]);
    }
}