<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function showProfile(){
        $user = User::select('users.id', 'users.name', 'email', 'role_id', 'role.name as role_name')
        ->join('role', 'users.role_id', '=', 'role.id')
        ->get();
        return view('user.index', [
            'users' => $user
        ]);
    }
}
