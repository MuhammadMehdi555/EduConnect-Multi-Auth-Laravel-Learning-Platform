<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Student;
class Comment extends Model
{
    public function user(){
        return $this->belongsTo(Student::class,'user_id');
    }


}
