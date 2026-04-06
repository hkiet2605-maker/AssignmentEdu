<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-4">
                <a href="{{ route('teacher.courses.show', $assignment->course_id) }}" class="text-gray-400 hover:text-indigo-600 transition">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                <div>
                    <p class="text-xs font-bold text-indigo-600 uppercase tracking-widest mb-1">Quản lý bài tập</p>
                    <h2 class="font-black text-2xl text-slate-800 leading-tight">Chi tiết & Chấm điểm</h2>
                </div>
            </div>
            
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-full transition duration-150 ease-in-out">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('teacher.assignments.edit', $assignment->id)" class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            {{ __('Chỉnh sửa bài tập') }}
                        </x-dropdown-link>

                        <div class="border-t border-gray-100"></div>
                        
                        <form id="delete-assignment-form" method="POST" action="{{ route('teacher.assignments.destroy', $assignment->id) }}">
                            @csrf
                            @method('DELETE')
                            <button type="button" onclick="confirmDeleteAssignment()" class="block w-full px-4 py-2 text-start text-sm leading-5 text-red-600 hover:bg-red-50 focus:outline-none transition duration-150 ease-in-out flex items-center gap-2 font-medium">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                                {{ __('Xóa bài tập') }}
                            </button>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                <h1 class="text-3xl font-black text-slate-900 mb-4">{{ $assignment->title }}</h1>
                <div class="flex items-center gap-4 mb-6">
                    <span class="bg-rose-100 text-rose-600 px-4 py-1 rounded-full text-xs font-black uppercase tracking-widest border border-rose-200">
                        Hạn nộp: {{ $assignment->deadline->format('d/m/Y - H:i') }}
                    </span>
                </div>
                <div class="prose prose-slate max-w-none text-gray-600 leading-relaxed bg-slate-50 p-6 rounded-2xl border border-slate-100">
                    {!! nl2br(e($assignment->description)) !!}
                </div>
            </div>

            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-6 py-4 rounded-2xl font-bold flex items-center gap-3 animate-bounce">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow-xl sm:rounded-3xl border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-white">
                    <h3 class="font-black text-slate-800 uppercase text-sm tracking-tighter flex items-center gap-2">
                        <span class="w-2 h-6 bg-indigo-600 rounded-full"></span>
                        Danh sách bài nộp của sinh viên
                    </h3>
                </div>
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 text-[11px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100">
                        <tr>
                            <th class="py-5 px-8">Học sinh</th>
                            <th class="py-5 px-4 text-center">Trạng thái</th>
                            <th class="py-5 px-4 text-center">Ngày nộp</th>
                            <th class="py-5 px-8">Chấm điểm & Nhận xét</th>
                            <th class="py-5 px-8 text-center">Tệp tin</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($students as $student)
                            @php 
                                $sub = $submissions->get($student->id); 
                                $isLate = $sub && $sub->created_at->gt($assignment->deadline);
                            @endphp
                            <tr class="hover:bg-indigo-50/30 transition duration-200">
                                <td class="py-6 px-8">
                                    <div class="flex items-center gap-3">
                                        <div class="w-11 h-11 rounded-2xl bg-slate-100 border border-slate-200 flex items-center justify-center font-black text-slate-500 shadow-sm">
                                            {{ substr($student->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="font-black text-slate-800 text-sm leading-tight">{{ $student->name }}</p>
                                            <p class="text-[11px] text-slate-400 mt-0.5 font-medium">{{ $student->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-6 px-4 text-center">
                                    @if($sub)
                                        <div class="flex flex-col items-center gap-1">
                                            <span class="bg-emerald-500 text-white px-3 py-1 rounded-full text-[10px] font-black shadow-sm shadow-emerald-100">ĐÃ NỘP</span>
                                            @if($isLate)
                                                <span class="bg-rose-50 text-rose-600 px-2 py-0.5 rounded text-[9px] font-black border border-rose-100">NỘP MUỘN</span>
                                            @endif
                                        </div>
                                    @else
                                        <span class="bg-slate-100 text-slate-400 px-3 py-1 rounded-full text-[10px] font-black">CHƯA NỘP</span>
                                    @endif
                                </td>
                                <td class="py-6 px-4 text-center text-xs text-slate-500 font-bold">
                                    {{ $sub ? $sub->created_at->format('H:i d/m/Y') : '-- : --' }}
                                </td>
                                <td class="py-6 px-8">
                                    @if($sub)
                                        <form action="{{ route('teacher.submissions.grade', $sub->id) }}" method="POST" class="space-y-2 max-w-[250px]">
                                            @csrf
                                            <div class="flex items-center gap-2">
                                                <div class="relative flex-grow">
                                                    <input type="number" name="grade" value="{{ $sub->grade }}" step="0.1" min="0" max="10" 
                                                        class="w-full text-xs font-black border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 bg-slate-50" placeholder="Điểm /10">
                                                </div>
                                                <button type="submit" class="bg-indigo-600 text-white p-2.5 rounded-xl hover:bg-indigo-700 shadow-lg shadow-indigo-100 transition active:scale-90">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                </button>
                                            </div>
                                            <textarea name="feedback" rows="1" class="text-[11px] border-slate-100 rounded-xl focus:ring-indigo-500 w-full font-medium bg-slate-50/50" placeholder="Viết nhận xét ngắn...">{{ $sub->feedback }}</textarea>
                                        </form>
                                    @else
                                        <div class="h-10 flex items-center justify-center">
                                            <span class="w-8 h-1 bg-slate-100 rounded-full"></span>
                                        </div>
                                    @endif
                                </td>
                                <td class="py-6 px-8 text-center">
                                    @if($sub)
                                        <a href="{{ route('teacher.submissions.download', $sub->id) }}" class="inline-flex items-center justify-center w-10 h-10 bg-indigo-50 text-indigo-600 rounded-2xl hover:bg-indigo-600 hover:text-white transition-all duration-300 group shadow-sm">
                                            <svg class="w-5 h-5 group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    function confirmDeleteAssignment() {
        Swal.fire({
            title: 'Xóa bài tập này?',
            text: "Toàn bộ dữ liệu và file bài nộp của học sinh sẽ bị mất vĩnh viễn!",
            icon: 'error',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Xóa ngay!',
            cancelButtonText: 'Quay lại',
            reverseButtons: true,
            customClass: {
                popup: 'rounded-3xl shadow-2xl border-none',
                title: 'font-black text-slate-800',
                confirmButton: 'rounded-xl px-6 py-3 font-bold',
                cancelButton: 'rounded-xl px-6 py-3 font-bold'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-assignment-form').submit();
            }
        })
    }
    </script>
</x-app-layout>