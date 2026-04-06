<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('teacher.courses.show', $course->id) }}" class="text-gray-400 hover:text-indigo-600 transition">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                Giao bài tập mới cho lớp: <span class="text-indigo-600">{{ $course->name }}</span>
            </h2>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl border border-gray-100 p-8">
                
                <form action="{{ route('teacher.assignments.store', $course->id) }}" method="POST">
                    @csrf
                    
                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Tiêu đề <span class="text-red-500">*</span></label>
                        <input type="text" name="title" value="{{ old('title') }}" class="w-full rounded-lg border-gray-300 focus:ring-indigo-200 focus:border-indigo-500" required>
                        @error('title')<p class="text-red-500 text-xs mt-2">{{ $message }}</p>@enderror
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Mô tả <span class="text-red-500">*</span></label>
                        <textarea name="description" rows="6" class="w-full rounded-lg border-gray-300 focus:ring-indigo-200 focus:border-indigo-500" required>{{ old('description') }}</textarea>
                    </div>

                    <div class="mb-8">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Hạn nộp <span class="text-red-500">*</span></label>
                        <input type="datetime-local" name="deadline" value="{{ old('deadline') }}" class="w-full md:w-1/2 rounded-lg border-gray-300 focus:ring-indigo-200 focus:border-indigo-500" required>
                    </div>

                    <div class="flex items-center justify-end border-t border-gray-100 pt-6">
                        <a href="{{ route('teacher.courses.show', $course->id) }}" class="mr-6 text-gray-500 hover:text-gray-800 font-semibold transition">Hủy bỏ</a>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-6 rounded-lg shadow-md transition">Đăng Bài</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>