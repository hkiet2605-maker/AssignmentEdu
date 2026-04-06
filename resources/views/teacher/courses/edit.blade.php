<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('teacher.courses.index') }}" class="text-gray-400 hover:text-indigo-600 transition" title="Quay lại danh sách">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                Chỉnh sửa Lớp học: <span class="text-indigo-600">{{ $course->name }}</span>
            </h2>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl border border-gray-100 p-8">
                
                <form action="{{ route('teacher.courses.update', $course->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-6">
                        <label for="name" class="block text-sm font-bold text-gray-700 mb-2">Tên Lớp Học <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name', $course->name) }}" 
                            class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition shadow-sm @error('name') border-red-500 @enderror" required>
                        @error('name')
                            <p class="text-red-500 text-xs mt-2 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-8">
                        <label for="description" class="block text-sm font-bold text-gray-700 mb-2">Mô tả</label>
                        <textarea name="description" id="description" rows="5" 
                            class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition shadow-sm">{{ old('description', $course->description) }}</textarea>
                    </div>

                    <div class="flex items-center justify-end border-t border-gray-100 pt-6">
                        <a href="{{ route('teacher.courses.index') }}" class="mr-6 text-gray-500 hover:text-gray-800 font-semibold transition">Hủy bỏ</a>
                        <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white font-bold py-2.5 px-6 rounded-lg shadow-md transition flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m13 13v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                            Lưu Thay Đổi
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>