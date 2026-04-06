<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('student.courses.index') }}" class="text-slate-400 hover:text-emerald-600 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <h2 class="font-black text-2xl text-slate-800 leading-tight">{{ $course->name }}</h2>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div
                        class="w-12 h-12 rounded-2xl bg-emerald-500 flex items-center justify-center text-white font-bold text-xl">
                        {{ substr($course->teacher->name, 0, 1) }}
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Giảng viên hướng dẫn</p>
                        <p class="font-bold text-slate-800">{{ $course->teacher->name }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Tổng bài tập</p>
                    <p class="text-xl font-black text-emerald-600">{{ $assignments->count() }}</p>
                </div>
            </div>

            <div class="space-y-4">
                <h3 class="font-black text-slate-700 uppercase text-sm tracking-widest ml-2">Danh sách bài tập</h3>
                @forelse($assignments as $assignment)
                    <div
                        class="group relative bg-white p-6 rounded-3xl shadow-sm border border-slate-100 hover:border-emerald-300 transition duration-300 overflow-hidden">
                        <a href="{{ route('student.assignments.show', $assignment->id) }}"
                            class="absolute inset-0 z-10"></a>

                        <div
                            class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 relative z-0">
                            <div class="flex-grow">
                                <h4 class="font-bold text-slate-800 text-lg group-hover:text-emerald-600 transition">
                                    {{ $assignment->title }}</h4>
                                <p class="text-slate-400 text-sm line-clamp-1 mt-1 italic">{{ $assignment->description }}
                                </p>
                            </div>
                            <div class="flex items-center gap-6">
                                <div class="text-right">
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Hạn nộp</p>
                                    <p class="text-sm font-black text-rose-500">{{ $assignment->deadline->format('d/m/Y') }}
                                    </p>
                                </div>
                                <div
                                    class="px-5 py-2 bg-emerald-50 text-emerald-600 rounded-xl font-bold text-sm group-hover:bg-emerald-500 group-hover:text-white transition">
                                    Làm bài
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-12 text-center text-slate-400 italic">Chưa có bài tập nào.</div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>