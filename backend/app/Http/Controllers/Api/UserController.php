<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function index()
    {
        // Fetch users and load their related branch and roles
        $users = User::with(['branch', 'roles'])->get();

        // Return the users as a JSON response
        return response()->json($users);
    }

    public function store(Request $request)
    {
        // 1. Validate the incoming data
        $validator = Validator::make($request->all(), [
            'username' => 'required|string|max:50|unique:users',
            'email' => 'required|string|email|max:100|unique:users',
            'password' => 'required|string|min:8',
            'full_name' => 'required|string|max:100',
            'branch_id' => 'required|exists:branches,id',
            'role_id' => 'required|exists:roles,id',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // 2. Create the new user
        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password_hash' => Hash::make($request->password),
            'full_name' => $request->full_name,
            'branch_id' => $request->branch_id,
        ]);

        // 3. Attach the role to the user
        $user->roles()->attach($request->role_id);

        // 4. Return the newly created user with its relationships
        $user->load(['branch', 'roles']);
        return response()->json($user, 201); // 201 means "Created"
    }
}
