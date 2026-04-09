<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Course;

class EnrollmentController extends Controller {

public function index(){
$students=Student::with('courses')->get();
return view('enrollments.index',compact('students'));
}

public function create(){
$students=Student::all();
$courses=Course::all();
return view('enrollments.create',compact('students','courses'));
}

public function store(Request $r){
$student=Student::find($r->student_id);
$course=Course::find($r->course_id);

if($student->courses()->where('course_id',$course->id)->exists()){
return back()->with('error','Duplicate');
}

$total=$student->courses()->sum('credits');

if($total+$course->credits>18){
return back()->with('error','Over credits');
}

$student->courses()->attach($course->id);

return back()->with('success','OK');
}
}
