<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\post;
use Illuminate\Support\Facades\Auth;
class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data=$request->validate([
            'title'=>'required|min:3|max:240',
            'description'=>'nullable',
        ],[
                'title.required' => 'Title is required.',
    'title.min' => 'Title must be at least 3 characters.',
    'title.max' => 'Title can be maximum 240 characters.',
        ]);
    $post = Auth::guard('student')->user()->posts()->create($data);
    if($post){
        return redirect()->back()->with('success','Post Added SuccessFully');
    }
    else{
        return redirect()->back()->with('error','Post Not Addedd');
    }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
public function destroy(string $id)
{
    Post::findOrFail($id)->delete();

    return redirect()->back()->with('success', 'Post deleted successfully');
}

}
