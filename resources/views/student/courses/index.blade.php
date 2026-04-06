<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight flex items-center gap-2">
            <svg class="w-7 h-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
            </svg>
            {{ __('Lớp học của tôi') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse ($courses as $course)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-lg transition duration-300 flex flex-col relative">
                        
                        <div class="h-32 bg-gradient-to-r from-emerald-500 to-teal-600 relative p-6 rounded-t-2xl">
                            <h3 class="text-xl font-bold text-white line-clamp-2 leading-tight">
                                {{ $course->name }}
                            </h3>
                            <p class="text-emerald-100 text-xs mt-1 italic font-medium">GV: {{ $course->teacher->name }}</p>
                            
                            <div class="absolute -bottom-6 right-6 w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-md text-xl font-black text-emerald-600 border-4 border-white">
                                {{ substr($course->name, 0, 1) }}
                            </div>
                        </div>

                        <div class="p-6 flex-grow flex flex-col justify-between">
                            <div class="mb-4">
                                <p class="text-gray-500 text-sm line-clamp-3">
                                    {{ $course->description ?: 'Chào mừng bạn đến với lớp học này. Chúc bạn có một khóa học bổ ích!' }}
                                </p>
                            </div>

                            <div class="pt-4 border-t border-gray-100">
                                <a href="{{ route('student.courses.show', $course->id) }}" 
                                   class="w-full inline-flex justify-center items-center px-4 py-2.5 bg-emerald-600 border border-transparent rounded-lg font-bold text-sm text-white uppercase tracking-widest hover:bg-emerald-700 active:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 transition shadow-md">
                                    Vào học ngay
                                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-20 text-center bg-white rounded-2xl border-2 border-dashed border-gray-200">
                        <div class="flex flex-col items-center">
                            
                            <p class="text-gray-500">Bạn chưa được thêm vào bất kỳ lớp học nào cả.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>