<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Profile;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
class StudentController extends Controller
{
    public function signup(){
        return view('signup');
    }
    public function dashboard(){
        $students=Student::with('profile')->get();
        $user=Auth::guard('student')->user();
        $cources=$user->cource;
        $posts=Post::with('student','comments.user.profile')->inRandomOrder()->take(20)->get();
        return view('dashboard',compact('posts','students','cources'));
    }
    public function signupSubmit(Request $request){
        $data=$request->validate([
        'name'=>'required|min:2',
        'email'=>'required|email|unique:students,email',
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
    $data['password']=Hash::make($data['password']);
    $user=Student::create($data);
    if($user){
        Auth::guard('student')->login($user);
        return redirect()->route('dashboard')->with('success','User Account created SuccessFully');
    }
    else{
        return redirect()->back()->with('error','Plaese Try Again');
    }
    }

    public function login(){
        return view('login');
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
        $user=Auth::guard('student')->attempt($data);
        if($user){
            return redirect()->route('dashboard')->with('success','Login SuccessFully');
        }
        else{
            return redirect()->back()->with('error','Your email or password is incorrect.');
        }
    }

    public function logout(){
        Auth::guard('student')->logout();
        return redirect()->route('login')->with('success','Loggout SuccessFullt');
    }

        public function profile(){
            $users=Student::with('profile')->get();
        $id =Auth::guard('student')->user()->id;
            $student=Student::with('posts.comments.user','profile')->find($id);
        return view('profile',compact('student','users'));
    }

   public function profileUpdate(Request $request){
    $student = Auth::guard('student')->user();

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:students,email,' . $student->id,
        'phone' => 'required|string|max:15',
        'address' => 'nullable|string|max:255',
        'dob' => 'nullable|date',
    ],[
        'name.required' => 'Name is required.',
        'name.max' => 'Name can be max 255 characters.',
        'email.required' => 'Email is required.',
        'email.email' => 'Enter a valid email.',
        'email.unique' => 'Email already taken.',
        'phone.required' => 'Phone is required.',
        'phone.max' => 'Phone can be max 15 characters.',
        'address.max' => 'Address can be max 255 characters.',
        'dob.date' => 'Enter a valid date.', 
    ]);

    $student->name = $request->name;
    $student->email = $request->email;
    $student->phone = $request->phone;
    $student->save();

    $profile = $student->profile ?? new Profile();
    $profile->address = $request->address;
    $profile->dob = $request->dob;

    if($request->hasFile('img')){
        $file = $request->file('img');
        $fileName = rand(100,999) . '_' . time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('profile'), $fileName);
        $profile->img = '/profile/' . $fileName;
    }

    $student->profile()->save($profile);

    return redirect()->back()->with('success','Profile updated successfully');
}

public function students(){
    $students=Student::with('profile')->get();
    return view('admin.student',compact('students'));
}
public function StudentDelete($id){
    $student=Student::findorFail($id);
    $delete=$student->delete();
    if($delete){
        return redirect()->back()->with('success','Student Deleted SuccessFully');
    }
    else{
        return redirect()->back()->with('error','student Not DEleted');
    }
}

}
