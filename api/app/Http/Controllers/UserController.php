<?php

namespace App\Http\Controllers;


use App\Models\Post;
use App\Models\User;

class UserController extends Controller{
    public function getAllUsers(){

        $user = Post::all();

        dd($user);
        return "hello";
    }
}
