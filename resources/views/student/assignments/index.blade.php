<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[10px] font-black text-emerald-600 uppercase tracking-widest mb-1">Hệ thống học tập</p>
                <h2 class="font-black text-2xl text-slate-800 leading-tight">Bảng vàng bài tập</h2>
            </div>
            <div class="flex items-center gap-2 bg-white px-5 py-2.5 rounded-2xl shadow-sm border border-slate-100">
                <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                <span class="text-xs font-black text-slate-700 uppercase tracking-tight">Tổng số: {{ $assignments->count() }} bài tập</span>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if($assignments->isEmpty())
                <div class="bg-white p-20 rounded-3xl border-2 border-dashed border-slate-200 text-center animate-fadeIn">
                    <div class="mx-auto w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center text-slate-300 mb-4 shadow-inner">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    </div>
                    <h3 class="text-lg font-black text-slate-800 uppercase italic tracking-tighter">Hiện tại chưa có bài tập nào</h3>
                    <p class="text-slate-400 text-sm mt-1">Hãy tham gia khóa học để nhận bài tập từ giảng viên.</p>
                </div>
            @else
                <div class="space-y-6">
                    @foreach($assignments as $assignment)
                        @php 
                            $submission = $assignment->submissions->first();
                            $isOverdue = now()->gt($assignment->deadline) && !$submission;
                        @endphp
                        
                        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 hover:shadow-xl hover:border-emerald-100 hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-row items-center p-6 gap-6 animate-fadeIn">
                            
                            <div class="flex-shrink-0 flex flex-col items-center justify-center gap-2 w-28 text-center py-4 px-2 bg-slate-50 rounded-2xl border border-slate-100">
                                <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-emerald-500 shadow-sm">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                </div>
                                <span class="text-[9px] font-black text-slate-600 uppercase tracking-tighter line-clamp-1 w-full px-1">
                                    {{ $assignment->course->name }}
                                </span>
                            </div>

                            <div class="flex-grow space-y-2">
                                <div class="flex items-center gap-3">
                                    <h3 class="text-xl font-black text-slate-800 leading-snug">
                                        {{ $assignment->title }}
                                    </h3>
                                    
                                    @if($submission)
                                        <span class="bg-emerald-50 text-emerald-600 px-3 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest border border-emerald-100 flex items-center gap-1.5">
                                            <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
                                            Đã nộp
                                        </span>
                                    @elseif($isOverdue)
                                        <span class="bg-rose-50 text-rose-600 px-3 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest border border-rose-100 flex items-center gap-1.5">
                                            <span class="w-1.5 h-1.5 bg-rose-500 rounded-full"></span>
                                            Quá hạn
                                        </span>
                                    @else
                                        <span class="bg-amber-50 text-amber-600 px-3 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest border border-amber-100 flex items-center gap-1.5">
                                            <span class="w-1.5 h-1.5 bg-amber-500 rounded-full animate-pulse"></span>
                                            Chưa nộp
                                        </span>
                                    @endif
                                </div>
                                
                                <p class="text-slate-500 text-sm line-clamp-1 italic leading-relaxed">
                                    {{ Str::limit($assignment->description, 150) }}
                                </p>
                            </div>

                            <div class="flex-shrink-0 flex items-center gap-6 border-l border-slate-100 pl-6 w-80">
                                <div class="flex flex-col flex-grow text-center">
                                    <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Hạn chót nộp bài</span>
                                    <span class="text-sm font-bold {{ $isOverdue ? 'text-rose-500' : 'text-slate-800' }}">
                                        {{ \Carbon\Carbon::parse($assignment->deadline)->format('H:i - d/m/Y') }}
                                    </span>
                                </div>
                                
                                <a href="{{ route('student.assignments.show', $assignment->id) }}" 
                                   class="flex items-center justify-center gap-2 px-6 py-3.5 {{ $submission ? 'bg-slate-800 hover:bg-slate-900' : 'bg-emerald-600 hover:bg-emerald-700' }} text-white rounded-xl font-black text-[11px] uppercase tracking-widest transition shadow-sm active:scale-95">
                                    {{ $submission ? 'Xem lại bài' : 'Nộp bài ngay' }}
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fadeIn {
            animation: fadeIn 0.4s ease-out forwards;
        }
    </style>
</x-app-layout>