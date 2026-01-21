<?php

namespace App\Http\Controllers;

use App\Models\ShoppingList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShoppingListController extends Controller
{
    // Get all shopping lists
    public function index()
    {
        $user = Auth::user();
        $shoppingLists = $user->shoppingLists()->with('items')->get();
        
        return response()->json([
            'success' => true,
            'data' => $shoppingLists
        ]);
    }

    // Create shopping list
    public function store(Request $request)
    {
        $request->validate([
            'list_name' => 'required|string|max:255'
        ]);

        $user = Auth::user();
        $shoppingList = $user->shoppingLists()->create([
            'list_name' => $request->list_name
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Shopping list created',
            'data' => $shoppingList
        ], 201);
    }

    // Get single shopping list
    public function show($id)
    {
        $user = Auth::user();
        $shoppingList = ShoppingList::where('id', $id)
            ->where('user_id', $user->id)
            ->with('items')
            ->first();
        
        if (!$shoppingList) {
            return response()->json([
                'success' => false,
                'message' => 'Shopping list not found'
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'data' => $shoppingList
        ]);
    }

    // Delete shopping list
    public function destroy($id)
    {
        $user = Auth::user();
        $shoppingList = ShoppingList::where('id', $id)
            ->where('user_id', $user->id)
            ->first();
        
        if (!$shoppingList) {
            return response()->json([
                'success' => false,
                'message' => 'Shopping list not found'
            ], 404);
        }
        
        $shoppingList->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Shopping list deleted'
        ]);
    }
}