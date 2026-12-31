<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CustomerControllers extends Controller
{
    //
    public function show(){
        return view('customer.list_customer');
    }

    public function store(){
        return view('customer.add_customer');
    }
}
