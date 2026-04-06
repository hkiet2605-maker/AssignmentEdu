<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $role = $request->query('role', 'teacher');

        $users = User::where('role', $role)
                     ->with('coursesAsTeacher') 
                     ->latest()
                     ->get();

        return view('admin.users.index', compact('users', 'role'));
    }
}
