<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('teacher.courses.show', $course->id) }}" class="text-gray-400 hover:text-indigo-600 transition">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                Chỉnh sửa bài tập: <span class="text-indigo-600">{{ $assignment->title }}</span>
            </h2>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl border border-gray-100 p-8">
                
                <form action="{{ route('teacher.assignments.update', $assignment->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Tiêu đề <span class="text-red-500">*</span></label>
                        <input type="text" name="title" value="{{ old('title', $assignment->title) }}" class="w-full rounded-lg border-gray-300 focus:ring-indigo-200 focus:border-indigo-500" required>
                        @error('title')<p class="text-red-500 text-xs mt-2 font-medium">{{ $message }}</p>@enderror
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Mô tả chi tiết <span class="text-red-500">*</span></label>
                        <textarea name="description" rows="6" class="w-full rounded-lg border-gray-300 focus:ring-indigo-200 focus:border-indigo-500" required>{{ old('description', $assignment->description) }}</textarea>
                    </div>

                    <div class="mb-8">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Hạn nộp (Deadline) <span class="text-red-500">*</span></label>
                        <input type="datetime-local" name="deadline" value="{{ old('deadline', $assignment->deadline->format('Y-m-d\TH:i')) }}" class="w-full md:w-1/2 rounded-lg border-gray-300 focus:ring-indigo-200 focus:border-indigo-500" required>
                    </div>

                    <div class="flex items-center justify-end border-t border-gray-100 pt-6">
                        <a href="{{ route('teacher.courses.show', $course->id) }}" class="mr-6 text-gray-500 hover:text-gray-800 font-semibold transition">Hủy bỏ</a>
                        <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white font-bold py-2.5 px-6 rounded-lg shadow-md transition flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m13 13v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                            Cập nhật Bài tập
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>