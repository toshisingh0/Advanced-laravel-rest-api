<?php

namespace App\Services;
use App\Models\Product;

class ProductNotificationService
{
    /**
     * Create a new class instance.
     */
    

    public function sendProductCreateNotification(Product $product){
        return "Product {$product->name} created successfully.";
    }
}
