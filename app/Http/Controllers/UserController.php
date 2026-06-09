<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;


class UserController extends Controller
{
    // to create this, php artisan make:controller UserController

    public function index(){
        Log::info("UserController index method called");
        return "REMOVE USER";
    }

    public function userInputParam($id, $name){
        Log::info("UserController userInputParam method called with id: $id and name: $name");
        $inputParameter = $id;

        return $name . ", Input parameter is: " . $inputParameter;
    } // from web.php

    public function userEdit($id, $name){
        Log::info("UserController userEdit method called with id: $id and name: $name");
        return "<a href = '".route('userDisplay', [$id, $name])."' >Edit User</a>";
    }

    public function userInfo($id){
        Log::info("UserController userInfo method called with id: $id");
        return "Your user id is " . $id;
    }

    public function userAdd(Request $request){
        $request->validate([
            'first_name'=> ['required'],
            'last_name'=> ['required'],
            'email'=> ['required', 'email', 'ends_with:@iskolarngbayan.pup.edu.ph'],
            'password'=> ['required', 'min:5']
        ],[
            'first_name.required'=> 'First name ngani!!!'
        ]);
        Log::info($request->first_name);
        Log::info($request->middle_name);
        Log::info($request->last_name);
        Log::info($request->email);
        Log::info($request->password);
        $result = DB::table('users')->get();
        return $result;
    }
}
 