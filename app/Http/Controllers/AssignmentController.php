<?php

namespace App\Http\Controllers;

use App\Notifications\SystemNotification;
use App\Models\Course;
use App\Models\Assignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class AssignmentController extends Controller
{
    public function index()
    {
        $assignments = Assignment::latest()->get(); 
        return view('teacher.dashboard', compact('assignments'));
    }

    public function create(Course $course)
    {
        return view('teacher.assignments.create', compact('course'));
    }

    public function store(Request $request, Course $course)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'deadline' => 'required|date|after:now',
        ]);

        $assignment = $course->assignments()->updateOrCreate(
            [
                'title' => $request->title,
                'course_id' => $course->id,
            ],
            [
                'description' => $request->description,
                'deadline' => $request->deadline,
            ]
        );

        $students = $course->students;
        if ($students->count() > 0) {
            $notificationData = [
                'title' => 'Bài tập mới: ' . $assignment->title,
                'message' => 'Giáo viên vừa giao bài tập mới trong lớp ' . $course->name,
                'url' => route('student.assignments.show', $assignment->id),
            ];

            foreach ($students as $student) {
                try {
                    $student->notify(new SystemNotification($notificationData));
                } catch (\Exception $e) {
                    Log::error("Không thể gửi thông báo cho SV {$student->id}: " . $e->getMessage());
                }
            }
        }

        return redirect()->route('teacher.courses.show', $course->id)
                         ->with('success', 'Bài tập đã được lưu và gửi thông báo thành công!');
    }

    public function edit($id)
    {
        $assignment = Assignment::findOrFail($id);
        $course = $assignment->course;
        return view('teacher.assignments.edit', compact('assignment', 'course'));
    }

    public function update(Request $request, $id)
    {
        $assignment = Assignment::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'deadline' => 'required|date|after:now',
        ]);

        $assignment->update($request->all());

        return redirect()->route('teacher.courses.show', $assignment->course_id)
                         ->with('success', 'Cập nhật bài tập thành công!');
    }

    public function destroy($id)
    {
        $assignment = Assignment::findOrFail($id);
        $courseId = $assignment->course_id;
        $assignment->delete();

        return redirect()->route('teacher.courses.show', $courseId)
                         ->with('success', 'Đã xóa bài tập!');
    }

    public function submissions(Assignment $assignment)
    {
        $students = $assignment->course->students;
        $submissions = $assignment->submissions->keyBy('student_id');

        return view('teacher.assignments.submissions', compact('assignment', 'students', 'submissions'));
    }

    public function downloadSubmission($id)
    {
        $submission = \App\Models\Submission::findOrFail($id);

        if (Storage::disk('public')->exists($submission->file_path)) {
            return Storage::disk('public')->download($submission->file_path);
        }

        return back()->with('error', 'File không tồn tại trên hệ thống.');
    }

    public function show(Assignment $assignment)
    {
        $students = $assignment->course->students;
        $submissions = $assignment->submissions->keyBy('student_id');

        return view('teacher.assignments.show', compact('assignment', 'students', 'submissions'));
    }

    public function grade(Request $request, $id)
    {
        $submission = \App\Models\Submission::findOrFail($id);

        $request->validate([
            'grade' => 'required|numeric|min:0|max:10',
            'feedback' => 'nullable|string|max:1000',
        ]);

        $submission->update([
            'grade' => $request->grade,
            'feedback' => $request->feedback,
        ]);

        $submission->student->notify(new \App\Notifications\SystemNotification([
            'title' => 'Đã có điểm',
            'message' => 'Bài tập ' . $submission->assignment->title . ' của bạn đã được chấm điểm.',
            'url' => route('student.assignments.show', $submission->assignment_id),
        ]));

        return back()->with('success', 'Đã cập nhật điểm và nhận xét!');
    }
}