<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
use illuminate\Support\Facades\Auth;
class CommentController extends Controller
{
    public function commentPost(Request $request,$id){
        
        $comment=$request->comment;
        $user_id=Auth::guard('student')->user()->id;
        $comments = new Comment();
        $comments->comment=$comment;
        $comments->user_id=$user_id;
        $comments->post_id=$id;
        $comments->save();
        return redirect()->back();
    }
}
