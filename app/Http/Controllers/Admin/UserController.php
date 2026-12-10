<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Models\Farm;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.users', [
            'users' => User::with('farm')->orderBy('role')->orderBy('name')->paginate(20),
            'farms' => Farm::orderBy('name')->get(),
        ]);
    }

    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();

        $user = new User(['name' => $data['name'], 'email' => $data['email'], 'password' => $data['password']]);
        // role et farm_id : affectés explicitement (jamais par mass assignment)
        $user->role = $data['role'];
        $user->farm_id = $data['role'] === User::ROLE_ADMIN ? null : $data['farm_id'];
        $user->save();

        return back()->with('success', 'Compte créé.');
    }
}
