<?php

namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(){
       $categories = Category::with('products')->get();
        return response()->json([
            'status' => true,
            'message' => 'Categories fetched successfully.',
            'data' => $categories
        ], 200);
    }

    public function store(Request $request){
        $request->validate = ([
        'name' => 'required|string|max:255'
        ]);

        $category = Category::create([
         'name' => $request->name
        ]);

        return response()->json([
          'status' => true,
          'message'=> 'Category create successfully',
          'category' => $category
        ],200);

    }

    public function update(Request $request, $id){
        $category = Category::findOrFail($id);
        $category->update([
         'name' => $request->name
        ]);

        return response()->json([
          'status' => true,
          'message'=> 'Category update successfully',
          'category' => $category
        ],200);
    }

    public function delete(Request $request, $id){
        $category = Category::findOrFail($id);
        $category->delete();

        return response()->json([
          'status' => true,
          'message'=> 'Category delete successfully'
        ],200);
    }
}
