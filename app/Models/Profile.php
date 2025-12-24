<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $table='profiles';
protected $fillable = ['dob', 'img', 'address', 'student_id'];
}
