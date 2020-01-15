<?php

namespace App\Models;

use Illuminate\Auth\Authenticatable;
use Illuminate\Contracts\Auth\Access\Authorizable as AuthorizableContract;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Database\Eloquent\Model;
use Laravel\Lumen\Auth\Authorizable;

class User extends Model implements AuthenticatableContract, AuthorizableContract
{
    protected $table = 'user';
    use Authenticatable, Authorizable;
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'username', 'guid',
    ];

    /**
     * The attributes excluded from the model's JSON form.
     *
     * @var array
     */



    public function posts(){
        return $this->hasMany(Post::class);
    }

    public static function findOrCreate($username)
    {
        $real = static::where('username', $username)->first();
        return $real ?: new static;
    }

}
