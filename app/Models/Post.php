<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Comment;
use App\Models\PostDocument;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
   use SoftDeletes;
    protected $fillable = ['user_id','title','description'];


      public function comments(){
        return $this->hasMany(Comment::class);
      }

      public function documents(){
        return $this->hasMany(PostDocument::class);
      }
}
