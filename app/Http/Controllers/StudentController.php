<?php
namespace App\Http\Controllers;

use App\Notifications\SystemNotification;
use App\Models\Course;
use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    public function index()
    {
        $courses = auth()->user()->coursesAsStudent()->with('teacher')->latest()->get();
        return view('student.courses.index', compact('courses'));
    }

    public function showCourse(Course $course)
    {
        if (!$course->students->contains(auth()->id())) {
            abort(403, 'Bạn không thuộc lớp học này.');
        }

        $assignments = $course->assignments()->latest()->get();
        return view('student.courses.show', compact('course', 'assignments'));
    }

    public function showAssignment(Assignment $assignment)
    {
        $course = $assignment->course;

        if (!$course->students->contains(auth()->id())) {
            abort(403);
        }

        $submission = Submission::where('assignment_id', $assignment->id)
            ->where('student_id', auth()->id())
            ->first();

        return view('student.assignments.show', compact('assignment', 'course', 'submission'));
    }

    public function submit(Request $request, Assignment $assignment)
    {
        if (now()->gt($assignment->deadline)) {
            return back()->with('error', 'Hệ thống đã khóa! Bạn không thể nộp bài sau thời hạn quy định.');
        }

        $oldSubmission = Submission::where('assignment_id', $assignment->id)
            ->where('student_id', auth()->id())
            ->first();

        if ($oldSubmission && $oldSubmission->grade !== null) {
            return back()->with('error', 'Bài làm của bạn đã được chấm điểm, không thể thay đổi!');
        }

        // 4. Validate file nộp lên
        $request->validate([
            'file' => 'required|file|mimes:pdf,doc,docx,zip,rar,png,jpg,jpeg|max:10240',
        ]);

        $file = $request->file('file');
        $originalName = $file->getClientOriginalName();

        $fileNameToStore = auth()->id() . '_' . time() . '_' . $originalName;

        if ($oldSubmission && Storage::disk('public')->exists($oldSubmission->file_path)) {
            Storage::disk('public')->delete($oldSubmission->file_path);
        }

        $path = $file->storeAs('submissions', $fileNameToStore, 'public');

        Submission::updateOrCreate(
            [
                'assignment_id' => $assignment->id,
                'student_id' => auth()->id()
            ],
            [
                'file_path' => $path,
                'file_name' => $originalName,
                'submitted_at' => now(),
            ]
        );

        $teacher = $assignment->course->teacher;
        $teacher->notify(new SystemNotification([
            'title' => 'Bài nộp mới',
            'message' => auth()->user()->name . ' vừa nộp bài cho ' . $assignment->title,
            'url' => route('teacher.assignments.show', $assignment->id), 
        ]));
        return back()->with('success', 'Nộp bài thành công! File của bạn đã được lưu giữ với tên gốc.');


    }
    public function destroySubmission(Submission $submission)
    {
        if ($submission->student_id !== auth()->id()) {
            abort(403);
        }

        Storage::disk('public')->delete($submission->file_path);
        $submission->delete();

        return back()->with('success', 'Đã xóa bài nộp thành công.');
    }
    public function allAssignments()
    {
        if (auth()->user()->role !== 'student') {
            abort(403, 'Trang này chỉ dành cho sinh viên.');
        }

        $user = auth()->user();
        $courseIds = $user->coursesAsStudent()->pluck('courses.id');

        $assignments = Assignment::whereIn('course_id', $courseIds)
            ->with([
                'course',
                'submissions' => function ($query) use ($user) {
                    $query->where('student_id', $user->id);
                }
            ])
            ->orderBy('deadline', 'asc')
            ->get();

        return view('student.assignments.index', compact('assignments'));
    }
}