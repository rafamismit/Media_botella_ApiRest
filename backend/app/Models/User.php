<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Auth;
use Psy\TabCompletion\Matcher\FunctionsMatcher;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'user';
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'id_role',
    ];

    protected $hidden = [
        'password'
    ];

    // Relaciones
    public function roles()
    {
        return $this->belongsTo(Role::class, 'id_role');
    }

    public function carts()
    {
        return $this->hasMany(Cart::class, 'id_user');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'id_user');
    }

    // Métodos CRUD
    public function getAll()
    {
        return User::all();
    }

    public function createUser(User $obj)
    {
        $obj->save();
        
        return $obj;
    }

    public function findUser($id)
    {
        return User::with('roles')->findOrFail($id);
    }

    public function updateUser(User $obj)
    {
        return $obj->save();
    }

    public function deleteUser(User $obj)
    {
        return $obj->delete();
    }

    public function authUser()
    {
        return Auth::user();
    }

    public function obtenerUserId()
    {
        return Auth::id();
    }
}