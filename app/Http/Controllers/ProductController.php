//Controller ko ProductPriceService ki dependency chahiye.

//Laravel Service Container automatically ProductPriceService ka object banakar inject kar deta hai.
<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use App\Notifications\ProductCreatedNotification;
use Illuminate\Http\Request;
use App\Http\Requests\ProductRequest;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use App\Services\ProductPriceService;
use App\Services\ProductNotificationService;

class ProductController extends Controller
{
    public function total(
        Product $product,
        ProductPriceService $priceService
    ) {
        $total = $priceService->calculateTotal(
            $product->price,
            $product->quantity
        );

        return response()->json([
            'product' => $product->name,
            'price' => $product->price,
            'quantity' => $product->quantity,
            'total' => $total
        ]);
    }
    public function index(Request $request)
    {
        $products = Product::query()
        ->when($request->search, function ($query,$search){
            $query->where('name', 'LIKE', "%{$search}%");
        })
        ->when($request->min_price, function($query, $price){
            $query->where('price', '>=', $price);
        })
        ->when($request->max_price, function($query, $price){
            $query->where('price', '<=', $price);
        })
        ->when($request->category, function ($query, $category) {
            $query->where('category_id', $category);
        })
        ->when($request->sort, function ($query, $sort) {
            $query->orderBy($sort);
        })
        ->paginate(30);

        return response()->json($products);    
    }

   
    public function store(ProductRequest $request)
    {
            // Laravel automatically ProductRequest ka object
           // method mein inject karta hai.

        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($data);

        $admin = User::where('role', 'admin')->first();

        $admin->notify(
            new ProductCreatedNotification($product)
        );

        return response()->json([
            'status' => true,
            'message' => "Product create successfully",
            'data' => $product
        ], 201);
    }

    public function update(ProductRequest $request, $id)
    {
        $product = Product::findOrFail($id);
        $data = $request->validated();

        if ($request->hasFile('image')) {

            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

        $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return response()->json([
            'status' => true,
            'message' => 'Product update successfully.',
            'data' => $product
        ], 200);
    }
    
    public function delete($id){
        $product = Product::findOrFail($id);
        $product->delete();

        return response()->json([
            'message' => 'Product delete successfully.',
            'data' => $product
        ], 200);
    }

    public function categoryProducts($category){
        $products = Product::where('category_id', $category)->get();
        return response()->json([
        'products' => $products
     ]);
    }
    
    public function __construct(
        // DEPENDENCY INJECTION:
        // ProductNotificationService ko Controller mein inject kar rahe hain.
        // Manually "new ProductNotificationService()" nahi kiya.
      private ProductNotificationService $notificationService  
    )
    {
        //
    }
}