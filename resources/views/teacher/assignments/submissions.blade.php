<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('teacher.courses.show', $assignment->course_id) }}" class="text-gray-400 hover:text-indigo-600 transition"><svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg></a>
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">Theo dõi nộp bài: {{ $assignment->title }}</h2>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl sm:rounded-xl border border-gray-100 overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr class="text-xs font-bold text-gray-500 uppercase">
                            <th class="py-4 px-6">Học sinh</th>
                            <th class="py-4 px-6 text-center">Trạng thái</th>
                            <th class="py-4 px-6 text-center">Ngày nộp</th>
                            <th class="py-4 px-6 text-center">Hành động</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($students as $student)
                            @php $sub = $submissions->get($student->id); @endphp
                            <tr class="hover:bg-gray-50 transition">
                                <td class="py-4 px-6 flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-xs">{{ substr($student->name, 0, 1) }}</div>
                                    <div>
                                        <p class="font-bold text-gray-800">{{ $student->name }}</p>
                                        <p class="text-xs text-gray-400">{{ $student->email }}</p>
                                    </div>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    @if($sub)
                                        <span class="bg-emerald-100 text-emerald-600 px-3 py-1 rounded-full text-xs font-bold">Đã nộp</span>
                                    @else
                                        <span class="bg-gray-100 text-gray-400 px-3 py-1 rounded-full text-xs font-bold">Chưa nộp</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-center text-sm text-gray-500">
                                    {{ $sub ? $sub->created_at->format('d/m/Y H:i') : '-' }}
                                </td>
                                <td class="py-4 px-6 text-center">
                                    @if($sub)
                                        <a href="{{ route('teacher.submissions.download', $sub->id) }}" class="inline-flex items-center gap-1 text-indigo-600 hover:underline font-bold">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                            Tải bài làm
                                        </a>
                                    @else
                                        <span class="text-gray-300 text-xs italic">Không có file</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>