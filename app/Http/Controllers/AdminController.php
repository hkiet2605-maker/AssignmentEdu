<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Course;
use App\Models\Assignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {
        $totalCourses = Course::count();
        $totalAssignments = Assignment::count();
        $totalUsers = User::count();
        $recentCourses = Course::with('teacher')->latest()->take(5)->get();
        $recentAssignments = Assignment::with('course')->latest()->take(5)->get();

        return view('admin.dashboard', compact('totalCourses', 'totalAssignments', 'totalUsers', 'recentCourses', 'recentAssignments'));
    }

    public function showUsers(Request $request)
    {
        $role = $request->query('role', 'teacher');


        $users = User::where('role', $role)
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('admin.users.index', compact('users', 'role'));
    }
    public function stats(Request $request)
    {
        $role = $request->query('role', 'teacher');
        $users = User::where('role', $role)
            ->with('coursesAsTeacher')
            ->paginate(10);

        return view('admin.stats', compact('users', 'role'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|string',
        ]);

        $roleSafe = strtolower(trim($request->role));

        \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'role' => $roleSafe,
        ]);

        return redirect()->route('admin.users.list', ['role' => $roleSafe])
            ->with('success', 'Thêm thành công!');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return back()->with('success', 'Đã xóa người dùng khỏi hệ thống!');
    }
}