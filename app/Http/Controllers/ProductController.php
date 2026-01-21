<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ProductController extends Controller
{
    private function makeApiRequest($url, $params = [])
    {
        try {
            $fullUrl = $url;
            if (!empty($params)) {
                $fullUrl .= '?' . http_build_query($params);
            }
            
           $ch = curl_init();

curl_setopt_array($ch, [
    CURLOPT_URL => $fullUrl,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 30,           // total timeout
    CURLOPT_CONNECTTIMEOUT => 15,     // connection timeout
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_USERAGENT => 'Mozilla/5.0 (Laravel)',
    CURLOPT_FOLLOWLOCATION => true,
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if (curl_errno($ch)) {
    throw new \Exception('CURL Error: ' . curl_error($ch));
}

curl_close($ch);

            
            if ($httpCode !== 200) {
                throw new \Exception("HTTP Error: " . $httpCode);
            }
            
            return json_decode($response, true);
            
        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function search(Request $request)
    {
        $request->validate([
            'query' => 'required|string|min:2|max:100',
            'page' => 'sometimes|integer|min:1',
            'page_size' => 'sometimes|integer|min:1|max:50'
        ]);

        $query = $request->input('query');
        $page = $request->input('page', 1);
        $pageSize = $request->input('page_size', 5);
        
        $cacheKey = 'product_search_' . md5($query . '_' . $page . '_' . $pageSize);
        
        if (Cache::has($cacheKey)) {
            return response()->json([
                'success' => true,
                'message' => 'Products retrieved from cache',
                'data' => Cache::get($cacheKey)
            ]);
        }

        try {
            $params = [
                'search_terms' => $query,
                'json' => 1,
                'page' => $page,
                'page_size' => $pageSize,
                'sort_by' => 'popularity'
            ];
            
            $data = $this->makeApiRequest('https://world.openfoodfacts.org/cgi/search.pl', $params);
            
            $formattedProducts = [];
            
            if (isset($data['products']) && is_array($data['products'])) {
                foreach ($data['products'] as $product) {
                    if (!empty($product['product_name'])) {
                        $formattedProducts[] = [
                            'id' => $product['code'] ?? uniqid(),
                            'name' => $product['product_name'],
                            'brand' => $product['brands'] ?? 'Unknown',
                            'image_url' => $product['image_url'] ?? null,
                            'image_small_url' => $product['image_small_url'] ?? null,
                            'quantity' => $product['quantity'] ?? null,
                            'categories' => $product['categories'] ?? null,
                            'nutrition_grade' => $product['nutrition_grades'] ?? null,
                            'ingredients_text' => $product['ingredients_text'] ?? null,
                            'stores' => $product['stores'] ?? null
                        ];
                    }
                }
            }
            
            $result = [
                'products' => $formattedProducts,
                'count' => $data['count'] ?? 0,
                'page' => $page,
                'page_size' => $pageSize
            ];
            
            Cache::put($cacheKey, $result, 3600);
            
            return response()->json([
                'success' => true,
                'message' => 'Products found successfully',
                'data' => $result
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error searching products: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        $cacheKey = 'product_details_' . $id;
        
        if (Cache::has($cacheKey)) {
            return response()->json([
                'success' => true,
                'message' => 'Product details from cache',
                'data' => Cache::get($cacheKey)
            ]);
        }

        try {
            $data = $this->makeApiRequest("https://world.openfoodfacts.org/api/v0/product/{$id}.json");
            
            if ($data['status'] === 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product not found'
                ], 404);
            }
            
            $product = $data['product'];
            
            $formattedProduct = [
                'id' => $product['code'] ?? $id,
                'name' => $product['product_name'] ?? 'Unknown',
                'brand' => $product['brands'] ?? 'Unknown',
                'image_url' => $product['image_url'] ?? null,
                'quantity' => $product['quantity'] ?? null,
                'categories' => $product['categories'] ?? null,
                'nutrition_grade' => $product['nutrition_grades'] ?? null,
                'ingredients_text' => $product['ingredients_text'] ?? null,
                'allergens' => $product['allergens'] ?? null,
                'stores' => $product['stores'] ?? null,
                'nutriments' => $product['nutriments'] ?? []
            ];
            
            Cache::put($cacheKey, $formattedProduct, 3600);
            
            return response()->json([
                'success' => true,
                'message' => 'Product details retrieved',
                'data' => $formattedProduct
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching product details: ' . $e->getMessage()
            ], 500);
        }
    }
}