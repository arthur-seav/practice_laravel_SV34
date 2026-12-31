<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    //
    public function displaySTudent(){
        return view('student.listStudent');
    }
    public function getStudentByID(int $id){
        return view('student.listStudent')->with($id,'studentID');
    }
}
