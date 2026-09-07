<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Post;
use App\Models\PostDocument;

class PostDocumentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $request->validate([
            'files' => ['required', 'array', 'max:5'],

            'files.*' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,pdf,mp4,mov,avi,mkv',
                'max:51200',
            ],
        ]);

        $documents = [];

        foreach ($request->file('files') as $file) {

            $path = $file->store(
                'posts/' . $post->id,
                'public'
            );

            $documents[] = $post->documents()->create([
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
            ]);
        }

        return response()->json([
            'message' => 'Files uploaded successfully',
            'data' => $documents,
        ], 201);
    }
}
