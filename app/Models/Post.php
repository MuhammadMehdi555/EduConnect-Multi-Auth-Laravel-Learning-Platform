<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Comment;
use App\Models\Like;
use Illuminate\Support\Facades\Auth;
class Post extends Model
{
    protected $table='posts';
    protected $fillable=['title','description'];
    public function comments(){
        return $this->hasMany(Comment::class);
    }
    public function student(){
        return $this->belongsTo(Student::class);
    }
    public function like(){
        return $this->hasMany(Like::class);
    }
    public function likeCheck(){
        $student=Auth::guard('student')->user()->id;
        return $this->like()->where('user_id',$student)->exists();
    }
}
