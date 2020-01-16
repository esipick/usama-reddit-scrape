<?php

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It is a breeze. Simply tell Lumen the URIs it should respond to
| and give it the Closure to call when that URI is requested.
|
*/


//UserController Routes

$router->group(['prefix' => 'users'], function () use ($router){
    $router->get('getAll', 'UserController@getAll');
    $router->get('getBy/{key}/{value}', 'UserController@getBy');
    $router->get('getPosts/{id}', 'UserController@getPosts');
});


//PostController Routes
$router->group(['prefix' => 'posts'], function () use ($router) {
   $router->get('getAll', 'PostController@getAll');
   $router->get('getBy/{key}/{value}', 'PostController@getBy');
   $router->delete('delete/{id}', 'PostController@delete');
});
