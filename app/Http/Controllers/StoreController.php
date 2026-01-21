<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class StoreController extends Controller
{
public function nearby(Request $request)
{
    $request->validate([
        'latitude' => 'required|numeric',
        'longitude' => 'required|numeric',
        'radius' => 'sometimes|numeric|min:100|max:50000'
    ]);

    $lat = $request->latitude;
    $lng = $request->longitude;
    $radius = $request->radius ?? 5000;

    $apiKey = env('GOOGLE_MAPS_API_KEY');

    if (!$apiKey) {
        return response()->json([
            'success' => false,
            'message' => 'Google Maps API key not configured'
        ], 500);
    }

    $cacheKey = 'stores_nearby_' . md5("{$lat}_{$lng}_{$radius}");

    if (Cache::has($cacheKey)) {
        return response()->json([
            'success' => true,
            'data' => Cache::get($cacheKey)
        ]);
    }

    try {
        // Prepare cURL request
        $ch = curl_init();
        
        $url = 'https://places.googleapis.com/v1/places:searchNearby';
        
        $postData = json_encode([
            'locationRestriction' => [
                'circle' => [
                    'center' => ['latitude' => $lat, 'longitude' => $lng],
                    'radius' => $radius
                ]
            ],
            'includedTypes' => ['grocery_store', 'supermarket'],
            'maxResultCount' => 20
        ]);
        
        $headers = [
            'X-Goog-Api-Key: ' . $apiKey,
            'X-Goog-FieldMask: places.displayName,places.location,places.formattedAddress,places.businessStatus,places.id',
            'Content-Type: application/json',
            'Accept: application/json'
        ];
        
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $postData,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_FOLLOWLOCATION => true,
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);
        
        // Check for cURL errors
        if ($response === false) {
            throw new \Exception('cURL error: ' . $curlError);
        }
        
        // Check HTTP status code
        if ($httpCode !== 200) {
            $errorData = json_decode($response, true);
            return response()->json([
                'success' => false,
                'message' => 'Google Places API returned error',
                'status_code' => $httpCode,
                'error' => $errorData['error']['message'] ?? $response
            ], 502);
        }
        
        $data = json_decode($response, true);
        
        if (!isset($data['places']) || empty($data['places'])) {
            $result = [
                'stores' => [],
                'count' => 0,
                'location' => ['latitude' => $lat, 'longitude' => $lng],
                'radius' => $radius
            ];
            
            Cache::put($cacheKey, $result, 1800); // Cache empty results too
            
            return response()->json([
                'success' => true,
                'data' => $result
            ]);
        }
        
        $stores = [];
        foreach ($data['places'] as $place) {
            // Extract display name (could be string or array with text field)
            $name = 'N/A';
            if (isset($place['displayName'])) {
                if (is_array($place['displayName']) && isset($place['displayName']['text'])) {
                    $name = $place['displayName']['text'];
                } elseif (is_string($place['displayName'])) {
                    $name = $place['displayName'];
                }
            }
            
            // Get address
            $address = $place['formattedAddress'] ?? 'Address not available';
            
            // Get location
            $latitude = $place['location']['latitude'] ?? null;
            $longitude = $place['location']['longitude'] ?? null;
            
            // For backward compatibility with old API format
            if (is_null($latitude) && isset($place['location']['lat'])) {
                $latitude = $place['location']['lat'];
            }
            if (is_null($longitude) && isset($place['location']['lng'])) {
                $longitude = $place['location']['lng'];
            }
            
            $stores[] = [
                'name' => $name,
                'address' => $address,
                'latitude' => $latitude,
                'longitude' => $longitude,
                'business_status' => $place['businessStatus'] ?? null,
                'place_id' => $place['id'] ?? null
            ];
        }
        
        $result = [
            'stores' => $stores,
            'count' => count($stores),
            'location' => ['latitude' => $lat, 'longitude' => $lng],
            'radius' => $radius
        ];
        
        Cache::put($cacheKey, $result, 1800); // Cache for 30 minutes
        
        return response()->json([
            'success' => true,
            'data' => $result
        ]);
        
    } catch (\Exception $e) {
        \Log::error('Google Places API Error: ' . $e->getMessage(), [
            'latitude' => $lat,
            'longitude' => $lng,
            'radius' => $radius
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Error finding stores',
            'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
        ], 500);
    }
}


}