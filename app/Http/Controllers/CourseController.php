<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;

class CourseController extends Controller
{
   public function index()
{
    $teacher = auth()->user();
    
    $courses = $teacher->coursesAsTeacher()
        ->withCount(['students', 'assignments'])
        ->latest()
        ->get();

    $totalStudents = $teacher->coursesAsTeacher()->withCount('students')->get()->sum('students_count');
    $activeAssignments = \App\Models\Assignment::whereIn('course_id', $courses->pluck('id'))
        ->where('deadline', '>', now())
        ->count();

return view('teacher.courses.index', compact('courses', 'totalStudents', 'activeAssignments'));}
    public function create()
    {
        return view('teacher.courses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Course::create([
            'teacher_id' => auth()->id(),
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('teacher.courses.index')->with('success', 'Đã tạo lớp học thành công!');
    }

    public function show($id)
    {
        // Lấy lớp học cùng với danh sách bài tập và học sinh bên trong
        $course = Course::with(['assignments', 'students'])->where('teacher_id', auth()->id())->findOrFail($id);
        return view('teacher.courses.show', compact('course'));
    }

    public function edit($id)
    {
        $course = Course::where('teacher_id', auth()->id())->findOrFail($id);
        return view('teacher.courses.edit', compact('course'));
    }

    public function update(Request $request, $id)
    {
        $course = Course::where('teacher_id', auth()->id())->findOrFail($id);
        $request->validate(['name' => 'required|string|max:255']);
        $course->update($request->all());
        return redirect()->route('teacher.courses.index')->with('success', 'Cập nhật lớp học thành công!');
    }

    public function destroy($id)
    {
        $course = Course::where('teacher_id', auth()->id())->findOrFail($id);
        $course->delete();
        return redirect()->route('teacher.courses.index')->with('success', 'Đã xóa lớp học!');
    }

    public function enroll(Request $request, Course $course)
    {
        $request->validate(['email' => 'required|email']);

        $student = User::where('email', $request->email)->where('role', 'student')->first();

        if (!$student) {
            return back()->with('error', 'Không tìm thấy học sinh nào với email này!');
        }

        if ($course->students()->where('user_id', $student->id)->exists()) {
            return back()->with('error', 'Học sinh này đã ở trong lớp rồi!');
        }

        $course->students()->attach($student->id);

        return back()->with('success', 'Đã thêm học sinh vào lớp thành công!');
    }

    public function removeStudent(Course $course, User $user)
    {
        $course->students()->detach($user->id);
        return back()->with('success', 'Đã xóa học sinh khỏi lớp.');
    }
}