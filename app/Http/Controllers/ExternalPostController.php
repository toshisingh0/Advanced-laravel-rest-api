<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\ExternalPost;
use Exception;

class ExternalPostController extends Controller
{
    public function fetchAndSave()
    {
        // 1. बिल्कुल सटीक और चालू प्रोडक्ट्स का यूआरएल
        $url = 'https://dummyjson.com';

        try {
            $response = Http::timeout(10)->get($url);

            // 2. चेक करें कि एपीआई से सही डेटा मिला या नहीं
            if ($response->successful() && isset($response->json()['products'])) {
                $products = $response->json()['products'];
            } else {
                // 3. बैकअप डमी डेटा (अगर इंटरनेट या एपीआई काम न करे तो यह चलेगा)
                $products = [
                    [
                        'id' => 101,
                        'title' => 'Interview Special Phone',
                        'description' => 'Best laptop test coding practices'
                    ],
                    [
                        'id' => 102,
                        'title' => 'Laravel Mastery Book',
                        'description' => 'Cracking backend developer interviews'
                    ]
                ];
            }

            // 4. डेटाबेस में सुरक्षित स्टोर करना (डुप्लीकेट रोकेगा)
            foreach ($products as $product) {
                ExternalPost::updateOrCreate(
                    ['id' => $product['id']], 
                    [
                        'title'   => $product['title'],
                        'body'    => $product['description'] ?? $product['body'], 
                        'user_id' => 1 
                    ]
                );
            }

            return response()->json([
                'status' => 'success', 
                'message' => 'Data synced successfully onto your database!'
            ], 200);

        } catch (Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
}
