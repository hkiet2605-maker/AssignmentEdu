<x-app-layout>
    <div class="space-y-8 animate-in fade-in duration-700">
        
        <div class="mb-8 flex items-center justify-between gap-4">
            <div class="border-l-4 border-blue-500 pl-4">
                <h2 class="text-2xl font-bold text-white tracking-tight">xin chào Amin</h2>
            </div>
            
            <div class="flex items-center gap-3">
                <button class="relative p-2.5 bg-[#1e293b] hover:bg-blue-600 rounded-full border border-slate-700 text-slate-300 hover:text-white transition-all duration-300 shadow-lg shadow-blue-500/5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                    </svg>
                    <span class="absolute top-0 right-0 w-3 h-3 bg-red-500 rounded-full border-2 border-[#0f172a] animate-bounce"></span>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            
            <div class="bg-[#1e293b] p-6 rounded-3xl border border-slate-700/50 hover:border-blue-500/50 transition-all duration-500 group relative overflow-hidden">
                <div class="absolute top-0 right-0 w-24 h-24 bg-blue-500/5 rounded-full -mr-10 -mt-10 group-hover:bg-blue-500/10 transition-all"></div>
                <div class="relative flex justify-between items-center">
                    <div>
                        <p class="text-xs font-bold text-blue-400 uppercase tracking-widest">Khóa học</p>
                        <h3 class="text-4xl font-bold text-white mt-2">{{ $totalCourses }}</h3>
                    </div>
                    <div class="p-4 bg-blue-500 shadow-lg shadow-blue-500/20 rounded-2xl text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                </div>
            </div>

            <div class="bg-[#1e293b] p-6 rounded-3xl border border-slate-700/50 hover:border-blue-500/50 transition-all duration-500 group relative overflow-hidden">
                <div class="relative flex justify-between items-center">
                    <div>
                        <p class="text-xs font-bold text-blue-400 uppercase tracking-widest">Bài tập</p>
                        <h3 class="text-4xl font-bold text-white mt-2">{{ $totalAssignments }}</h3>
                    </div>
                    <div class="p-4 bg-blue-600 shadow-lg shadow-blue-600/20 rounded-2xl text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                    </div>
                </div>
            </div>

            <div class="bg-[#1e293b] p-6 rounded-3xl border border-slate-700/50 hover:border-blue-500/50 transition-all duration-500 group relative overflow-hidden">
                <div class="relative flex justify-between items-center">
                    <div>
                        <p class="text-xs font-bold text-blue-400 uppercase tracking-widest">Thành viên</p>
                        <h3 class="text-4xl font-bold text-white mt-2">{{ $totalUsers }}</h3>
                    </div>
                    <div class="p-4 bg-blue-700 shadow-lg shadow-blue-700/20 rounded-2xl text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-[#1e293b] rounded-[2rem] border border-slate-700/50 shadow-2xl overflow-hidden">
            <div class="px-8 py-6 flex items-center justify-between">
                <h3 class="text-white font-bold flex items-center gap-3">
                    <span class="w-2 h-6 bg-blue-500 rounded-full"></span>
                    Khóa học mới nhất
                </h3>
                <a href="#" class="text-xs font-bold text-blue-400 hover:text-blue-300 transition-all underline underline-offset-4">Xem tất cả khóa học</a>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-800/50 text-blue-400 text-[11px] uppercase font-bold tracking-widest border-b border-slate-700">
                            <th class="px-8 py-4">Khóa học</th>
                            <th class="px-8 py-4 text-center">Người dạy</th>
                            <th class="px-8 py-4 text-right">Chi tiết</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700/50">
                        @forelse($recentCourses as $course)
                            <tr class="hover:bg-slate-800/30 transition-all duration-300">
                                <td class="px-8 py-5">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-blue-700 text-white flex items-center justify-center font-bold shadow-md shadow-blue-500/20">
                                            {{ substr($course->name, 0, 1) }}
                                        </div>
                                        <span class="font-semibold text-slate-200">{{ $course->name }}</span>
                                    </div>
                                </td>
                                <td class="px-8 py-5 text-center">
                                    <span class="px-3 py-1 bg-blue-500/10 text-blue-400 rounded-lg text-xs font-bold border border-blue-500/20">
                                        {{ $course->teacher->name ?? 'Giảng viên' }}
                                    </span>
                                </td>
                                <td class="px-8 py-5 text-right">
                                    <button class="p-2.5 bg-slate-800 hover:bg-blue-600 rounded-xl text-slate-400 hover:text-white transition-all border border-slate-700 hover:border-blue-500">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>