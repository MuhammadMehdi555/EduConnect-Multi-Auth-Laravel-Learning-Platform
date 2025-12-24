<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cource;
class CourceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cources=Cource::latest()->paginate('8');
        return view('admin.cource',compact('cources'));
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
            'description'=>'required',
            'title'=>'required',
        ],[
            'title.required' => 'title is required',
            'description.required' => 'description is required',
        ]);
        $user=Cource::create($data);
        if($user){
            return redirect()->back()->with('success',$data['title'].'Cource Added SuccessFully');
        }
        else{
            return redirect()->back()->with('error','Cource No Added');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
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
        //
    }
}
