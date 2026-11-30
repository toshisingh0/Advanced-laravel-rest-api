<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Requests\PostRequest;
use App\Models\Post;
use App\Models\Comment;

class PostController extends Controller
{

    public function index(){
        $post = Post::withCount('comments')->get();
         return response()->json([
        'message'=>'Posts fetch successfully',
        'post' => $post

        ],201);
    }
    public function store(PostRequest $request){
        $data = $request->validated();

        $post = Post::create($data);
        return response()->json([
            'status' => true,
            'message' => 'Post created successfully.',
            'data' => $post
        ], 201);
    }

     public function update(PostRequest $request,$id){
        $post = Post::findOrFail($id); 
        $data = $request->validated();

         $post->update($data);
        return response()->json([
            'status' => true,
            'message' => 'Post update successfully.',
            'data' => $post
        ], 201);
    }

    public function show($id)
    {
        $post = Post::findOrFail($id);

        return response()->json([
            'message' => 'Post fetch successfully',
            'post' => $post
        ]);
    }

     public function delete(Request $request,$id){
        $post = Post::findOrFail($id); 

         $post->delete();
        return response()->json([
            'status' => true,
            'message' => 'Post delete successfully.',
            'data' => $post
        ], 201);
    }

    public function trashed()
    {
        $posts = Post::onlyTrashed()->get();

        return response()->json([
            'data' => $posts
        ]);
    }
    public function restore($id)
    {
        $post = Post::onlyTrashed()->findOrFail($id);

        $post->restore();

        return response()->json([
            'message' => 'Post restored successfully'
        ]);
    }
    public function forceDelete($id)
    {
        $post = Post::onlyTrashed()->findOrFail($id);

        $post->forceDelete();

        return response()->json([
            'message' => 'Post permanently deleted'
        ]);
    }

}
