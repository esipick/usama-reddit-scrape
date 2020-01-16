<?php


namespace App\Http\Controllers;


use App\Models\Post;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class PostController
 * @package App\Http\Controllers
 */
class PostController extends Controller
{
    /**
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAll(){
        $posts = Post::with('user')->orderBy('created_at', 'desc')->get();
        return response()->json($posts, Response::HTTP_OK);
    }


    /**
     * @param $key
     * @param $value
     * @return \Illuminate\Http\JsonResponse
     */
    public function getBy($key, $value){
        if (Schema::hasColumn('post', $key)){
            $posts = Post::where($key, $value)->get();

            return \response()->json($posts, Response::HTTP_OK);
        } else {
            return \response()->json(['error' => 'Not Authorized'], Response::HTTP_FORBIDDEN);
        }
    }

    /**
     * @param $id
     * @return \Illuminate\Http\JsonResponse|null
     */
    public function delete($id)
    {
        $post = Post::find($id);
        if (!empty($post)){
            $post->delete();
            return \response()->json(['status' => 'Success'], Response::HTTP_OK);
        } else {
            return \response()->json(['error' => 'Not Found'], Response::HTTP_NOT_FOUND);
        }
    }
}
