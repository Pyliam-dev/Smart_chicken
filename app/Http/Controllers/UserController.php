<?php

namespace App\Http\Controllers;
use app\Models\Users;

class UserController extends Controller
{
    public function index(){
        $users = User::all();
        return response()->json($users);

    }
    //
}
