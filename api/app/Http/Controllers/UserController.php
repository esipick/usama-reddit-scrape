<?php

namespace App\Http\Controllers;


use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class UserController
 * @package App\Http\Controllers
 */
class UserController extends Controller{
    /**
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAll(){
        $users = User::all();
        return response()->json($users, Response::HTTP_OK);
    }

    /**
     * @param $key
     * @param $value
     * @return \Illuminate\Http\JsonResponse
     *
     */
    public function getBy($key, $value){
        if (Schema::hasColumn('user', $key)){
            $users = User::where($key, $value)->get();

            return \response()->json($users, Response::HTTP_OK);
        } else {
            return \response()->json(['error' => 'Not Authorized'], Response::HTTP_FORBIDDEN);
        }
    }

    /**
     * @param $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function getPosts($id){
        $posts = User::with('posts')->find($id);
        return \response()->json($posts, Response::HTTP_OK);
    }
}
