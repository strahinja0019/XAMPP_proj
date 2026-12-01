<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;

class CompanyController extends Controller
{
    // Return the companies index view
    function index() {
        $companies = Company::all();
        return view('companies.index',compact('companies'));
    }

    // Return the companies create view
    function create() {
        return view('companies.create');
    }

    function store(Request $request){
        //first validate
        $request->validate([
            'name'=>'required',
            'email'=>'required|email'     
        ]);
        //dd($request->all());
        Company::create($request->all());
        return redirect()->route('companies.index')->with('message','Company has been successfully added');
    }

    function show($id) {
        $company = Company::find($id);
        return view('companies.show', compact('company'));
    }
}
