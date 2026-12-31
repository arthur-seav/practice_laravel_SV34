<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class categoryController extends Controller
{
    //
    public function getCategory(){
        return view('category.list_category');
    }

    public function getIdName(int $id, string $name){
        return view('category.list_category', compact('id','name'));
    }
}
