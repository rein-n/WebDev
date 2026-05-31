<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class FormController extends Controller
{
    public function index(){
        return view('form');
    }

    public function store(Request $request){
        // Validate and process the form data
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        // For now, just redirect back with success message
        return redirect()->route('form')->with('success', 'Registration successful!');
    }
}