<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('teacher.courses.index') }}" class="text-gray-400 hover:text-indigo-600 transition" title="Quay lại">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                {{ __('Tạo Lớp Học Mới') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl border border-gray-100 p-8">
                
                <form action="{{ route('teacher.courses.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-6">
                        <label for="name" class="block text-sm font-bold text-gray-700 mb-2">Tên Lớp Học <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" 
                            class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition shadow-sm @error('name') border-red-500 @enderror" 
                            placeholder="Đặt tên cho lớp học của bạn" required autofocus>
                        @error('name')
                            <p class="text-red-500 text-xs mt-2 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-8">
                        <label for="description" class="block text-sm font-bold text-gray-700 mb-2">Mô tả (Không bắt buộc)</label>
                        <textarea name="description" id="description" rows="5" 
                            class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition shadow-sm" 
                            placeholder="Giới thiệu ngắn gọn về lớp học này...">{{ old('description') }}</textarea>
                    </div>

                    <div class="flex items-center justify-end border-t border-gray-100 pt-6">
                        <a href="{{ route('teacher.courses.index') }}" class="mr-6 text-gray-500 hover:text-gray-800 font-semibold transition">Hủy bỏ</a>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-6 rounded-lg shadow-md transition duration-150 ease-in-out flex items-center gap-2">
                            Tạo Lớp Học
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>