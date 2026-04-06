<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-4">
                <a href="{{ route('teacher.courses.index') }}"
                    class="text-gray-400 hover:text-indigo-600 transition"><svg class="w-7 h-7" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg></a>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">{{ $course->name }}</h2>
            </div>
            <a href="{{ route('teacher.assignments.create', $course->id) }}"
                class="bg-indigo-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-indigo-700 transition shadow-md">+
                Giao bài tập mới</a>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            @if (session('success'))
                <div class="mb-6 bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-md shadow-sm">
                    <span class="text-emerald-700 font-medium">{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-md shadow-sm">
                    <span class="text-red-700 font-medium">{{ session('error') }}</span>
                </div>
            @endif

            <div class="bg-white shadow-xl sm:rounded-xl border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                        </path>
                    </svg>
                    Bài tập đã giao
                </h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                            <tr>
                                <th class="py-3 px-4">Thông tin bài tập</th>
                                <th class="py-3 px-4 text-right">Hạn nộp</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($course->assignments as $assignment)
                                <tr class="hover:bg-indigo-50/50 transition cursor-pointer relative group">
                                    <td class="py-4 px-4">
                                        <a href="{{ route('teacher.assignments.show', $assignment->id) }}"
                                            class="absolute inset-0 z-10"></a>

                                        <div class="relative z-0">
                                            <span class="font-bold text-indigo-600 group-hover:text-indigo-800 transition">
                                                {{ $assignment->title }}
                                            </span>
                                            <p class="text-xs text-gray-400 mt-1 line-clamp-1 italic">
                                                {{ $assignment->description }}
                                            </p>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 text-right relative z-0">
                                        <span class="bg-rose-100 text-rose-600 px-3 py-1 rounded-full text-xs font-bold">
                                            {{ $assignment->deadline->format('d/m/Y - H:i') }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="py-8 text-center text-gray-500 italic">Chưa có bài tập nào.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="bg-white shadow-xl sm:rounded-xl border border-gray-100 p-6">
                <div class="flex justify-between items-center mb-6 border-b border-gray-100 pb-4">
                    <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                            </path>
                        </svg>
                        Sinh viên trong lớp ({{ $course->students->count() }})
                    </h3>

                    <form action="{{ route('teacher.courses.enroll', $course->id) }}" method="POST"
                        class="flex items-center gap-2">
                        @csrf
                        <input type="email" name="email" placeholder="Nhập email sinh viên..."
                            class="text-sm rounded-md border-gray-300 focus:border-emerald-500 focus:ring-emerald-500 w-64"
                            required>
                        <button type="submit"
                            class="bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2 rounded-md text-sm font-bold shadow-sm transition flex items-center gap-1">
                            + Thêm
                        </button>
                    </form>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach($course->students as $student)
                        <div class="flex items-center justify-between p-3 border border-gray-100 rounded-lg bg-gray-50">
    <div class="flex items-center">
        <div class="w-10 h-10 rounded-full bg-indigo-500 flex items-center justify-center text-white font-bold mr-3">
            {{ substr($student->name, 0, 1) }}
        </div>
        <div>
            <p class="font-bold text-gray-800">{{ $student->name }}</p>
            <p class="text-xs text-gray-500">{{ $student->email }}</p>
        </div>
    </div>
    
    <form id="remove-student-form-{{ $student->id }}" 
          action="{{ route('teacher.courses.students.destroy', [$course->id, $student->id]) }}" 
          method="POST">
        @csrf
        @method('DELETE')
        <button type="button" 
                onclick="confirmRemoveStudent('{{ $student->id }}', '{{ $student->name }}')" 
                class="text-gray-300 hover:text-red-500 transition p-1">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </form>
</div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

<script>
    function confirmRemoveStudent(studentId, studentName) {
        Swal.fire({
            title: 'Gỡ sinh viên?',
            html: `Bạn có chắc muốn gỡ sinh viên <b>${studentName}</b> khỏi lớp học này không?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#f59e0b', // Màu Amber-500 (Vàng cam cảnh báo)
            cancelButtonColor: '#94a3b8',  // Màu Slate-400
            confirmButtonText: 'Đồng ý',
            cancelButtonText: 'Hủy bỏ',
            reverseButtons: true,
            customClass: {
                popup: 'rounded-3xl shadow-2xl border-none',
                title: 'font-black text-slate-800',
                confirmButton: 'rounded-xl px-6 py-3 font-bold',
                cancelButton: 'rounded-xl px-6 py-3 font-bold'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-student-form-' + studentId).submit();
            }
        })
    }
</script>