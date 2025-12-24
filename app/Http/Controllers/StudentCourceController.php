<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cource;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;
class StudentCourceController extends Controller
{
    public function cources(){
            $cources=Cource::all();
        return view('cource',compact('cources'));
    }
    public function courceAdd($cource_id){
        $student=Auth::guard('student')->user();
        if($student->cource->contains($cource_id)){
            $student->cource()->detach($cource_id);
        }
        else{
        $student->cource()->attach($cource_id);}
        return redirect()->back();
    }
    public function allusers($cource_id){
        $cource=Cource::findOrFail($cource_id);
        $students=$cource->student()->with('profile')->get();
            return view('admin.cource-student', compact('cource', 'students'));

    }
    public function studentRemove($id,$cource_id){
        $cource=Cource::findOrFail($cource_id);
        $cource->student()->detach($id);
        return redirect()->back();
    }
    public function studentAllCource($id){
        $student=Student::with('profile')->findOrFail($id);
        $cources=$student->cource()->get();
        return view('admin.student-cource',compact('student','cources'));
    }

}
