<?php

namespace App\Models;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use App\Models\Permission;

class Role extends Model
{
    public function user(){
        return $this->belongsTo(User::class);
    }

    public function permissions()
    {
        return $this->hasMany(Permission::class);
    }
}
