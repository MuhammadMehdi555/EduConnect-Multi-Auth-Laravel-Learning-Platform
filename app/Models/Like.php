<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Post;
use App\Models\Student;
class Like extends Model
{
    protected $fillable=['post_id','user_id'];
    public function student(){
        return $this->belongsTo(Student::class);
    }
    public function post(){
        return $this->belongsTo(Post::class);
    }
}
