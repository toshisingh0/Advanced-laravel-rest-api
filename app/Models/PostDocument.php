<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Models\Post;

class PostDocument extends Model
{

    protected $fillable = ['post_id','file_name','file_path','file_type','file_size'];
    public function post(){
        return $this->belongsTo(Post::class);
    }
}
