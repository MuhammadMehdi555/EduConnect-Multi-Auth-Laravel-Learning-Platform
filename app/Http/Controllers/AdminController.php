<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\Post;
use App\Models\Student;
use App\Models\Cource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
class AdminController extends Controller
{
    public function login(){
        return view('admin.login');
    }
    public function signup(){
        return view('admin.signup');
    }
    public function dashboard(){
        $totalStudent=Student::count();
        $totalPost=Post::count();
        $totalCource=Cource::count();
        $students=Student::latest()->take(3)->get();
        return view('admin.dashboard',compact('totalStudent','totalPost','totalCource','students'));
    }
    public function cource(){
        return view('admin.cource');
    }

    public function post(){
        $posts=Post::with('student')->get();
        return view('admin.post',compact('posts'));
    }
    public function postDelete($id){
        Post::findOrFail($id)->delete();
        return redirect()->back();
    }
    public function signupSubmit(Request $request){
        $data=$request->validate([
        'name'=>'required|min:2',
        'email'=>'required|email|unique:admins,email',
        'password'=>'required|min:4|max:8|confirmed',
        'phone'=>'required',
    ],[
        'name.required' => 'Name is required',
        'name.min' => 'Name must be at least 2 characters',
        'email.required' => 'Email is required',
        'email.email' => 'Email must be valid',
        'email.unique' => 'This email is already registered',
        'password.required' => 'Password is required',
        'password.min' => 'Password must be at least 4 characters',
        'password.max' => 'Password cannot exceed 8 characters',
        'phone.required' => 'Phone number is required',
            'password.confirmed' => 'Password confirmation does not match',
    ]);
    $data['password'] = Hash::make($data['password']);
    $data['role']='admin';
    $user=Admin::create($data);
    if($user){
        Auth::guard('admin')->login($user);
        return redirect()->route('admin-dashboard')->with('success','Admin Added SuccessFully');
    }
    else{
        return redirect()->back()->with('error','please Try again');
    }
    }
    public function logout(){
        Auth::guard('admin')->logout();
        return redirect()->route('admin-login')->with('success','Admin Logout SuccessFully');
    }
    public function loginSubmit(Request $request){
        $data=$request->validate([
            'email'=>'required|email',
            'password'=>'required',
        ],[
        'email.required' => 'Email is required',
        'email.email' => 'Email must be valid',
        'password.required' => 'Password is required',
        ]);
        $user=Auth::guard('admin')->attempt($data);
        if($user){
            return redirect()->route('admin-dashboard')->with('success','Login SuccessFully');
        }
        else{
            return redirect()->back()->with('error','Your email or password is incorrect.'
        );
        }
        
    }
    public function courceDelete($id){
        Cource::findOrFail($id)->delete();
        return redirect()->back();
    }

}
