<?php

namespace App\Models;
use App\Models\Profile;
use App\Models\Post;
use App\Models\Comment;
use App\Models\Like;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Student extends Authenticatable
{
    protected $fillable=['name','email','password','phone'];
    protected $hidden=['password'];
    public function profile(){
       return $this->hasOne(Profile::class);
    }

    public function posts(){
        return $this->hasMany(Post::class);
    }
    public function like(){
        return $this->hasMany(Like::class);
    }
    public function cource(){
        return $this->belongsToMany(Cource::class,'course_students');
    }

}
