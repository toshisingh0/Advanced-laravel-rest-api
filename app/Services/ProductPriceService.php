<?php

namespace App\Services;

class ProductPriceService
{
    /**
     * Create a new class instance.
     */

    public function CalculateTotal($price, $quantity){
       return $price * $quantity;
    }
    public function __construct()
    {
        //
    }
}
