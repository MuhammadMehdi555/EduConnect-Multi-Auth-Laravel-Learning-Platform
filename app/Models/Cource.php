<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cource extends Model
{
    protected $fillable=['title','description'];
    public function student(){
        return $this->belongsToMany(Student::class,'course_students');
    }
}
