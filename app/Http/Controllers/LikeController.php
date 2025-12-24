<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Like;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;
class LikeController extends Controller
{
    public function like(Post $post){
        
        $student_id=Auth::guard('student')->user()->id;
        $already=$post->like()->where('user_id',$student_id)->exists();
        if($already){
           $post->like()->where('user_id',$student_id)->delete();
        }
        else{
            $post->like()->create([
                'user_id'=>$student_id,
            ]); 
        }
        return redirect()->back();
    }
}
