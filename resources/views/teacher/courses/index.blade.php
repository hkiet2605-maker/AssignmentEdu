<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight flex items-center gap-2">
                <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                    </path>
                </svg>
                {{ __('Quản lý Lớp học') }}
            </h2>
            <a href="{{ route('teacher.courses.create') }}"
                class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-lg font-semibold text-sm text-white uppercase tracking-widest hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition shadow-md">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Tạo lớp mới
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-6 bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-md shadow-sm flex items-center">
                    <svg class="w-6 h-6 text-emerald-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span class="text-emerald-700 font-medium">{{ session('success') }}</span>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse ($courses as $course)
                    <div
                        class="bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-lg transition duration-300 flex flex-col relative">

                        <div class="h-32 bg-gradient-to-r from-blue-500 to-blue-700 relative p-6 rounded-t-2xl">
                            <h3 class="text-xl font-bold text-white line-clamp-2 leading-tight">
                                {{ $course->name }}
                            </h3>
                            <div
                                class="absolute -bottom-6 right-6 w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-md text-xl font-black text-blue-600 border-4 border-white">
                                {{ substr($course->name, 0, 1) }}
                            </div>
                        </div>

                        <div class="p-6 flex-grow flex flex-col justify-between">
                            <p class="text-gray-500 text-sm line-clamp-3 mb-4">
                                {{ $course->description ?: 'Chưa có mô tả cho lớp học này.' }}
                            </p>

                            <div class="flex items-center justify-between mt-auto pt-4 border-t border-gray-100">
                                <a href="{{ route('teacher.courses.show', $course->id) }}"
                                    class="text-blue-600 font-bold hover:text-blue-800 transition flex items-center text-sm">
                                    Vào lớp học <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>

                                <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                                    <button @click="open = !open"
                                        class="p-2 text-gray-400 hover:text-blue-600 hover:bg-gray-100 rounded-full transition">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path
                                                d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z" />
                                        </svg>
                                    </button>

                                    <div x-show="open" x-transition
                                        class="absolute right-0 bottom-full mb-2 w-48 bg-white border border-gray-200 rounded-lg shadow-xl z-50 py-1"
                                        style="display: none;">

                                        <a href="{{ route('teacher.courses.edit', $course->id) }}"
                                            class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition">
                                            <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                </path>
                                            </svg>
                                            Sửa lớp học
                                        </a>

                                        <div class="border-t border-gray-100"></div>

                                        <form id="delete-course-form-{{ $course->id }}" method="POST"
                                            action="{{ route('teacher.courses.destroy', $course->id) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                onclick="confirmDeleteCourse('{{ $course->id }}', '{{ $course->name }}')"
                                                class="w-full text-left flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition font-medium">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                    </path>
                                                </svg>
                                                Xóa lớp học
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-16 text-center bg-white rounded-2xl border border-gray-100 border-dashed">
                        <div class="flex flex-col items-center justify-center">
                            <div class="bg-blue-50 p-4 rounded-full mb-3">
                                <svg class="h-10 w-10 text-blue-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-800">Bạn chưa tạo lớp học nào</h3>
                            <p class="mt-1 text-sm text-gray-500 mb-6">Hãy bắt đầu bằng cách tạo một lớp học tập mới.</p>
                            
                            <a href="{{ route('teacher.courses.create') }}"
                                class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 transition shadow-lg">
                                Tạo lớp ngay
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>

<script>
    function confirmDeleteCourse(courseId, courseName) {
        Swal.fire({
            title: 'Xóa lớp học này?',
            html: `Bạn đang chuẩn bị xóa lớp <b>"${courseName}"</b>.<br><span class="text-rose-500 text-sm">Toàn bộ bài tập và dữ liệu bên trong sẽ mất sạch!</span>`,
            icon: 'error',
            showCancelButton: true,
            confirmButtonColor: '#ef4444', // Red-500
            cancelButtonColor: '#94a3b8',  // Slate-400
            confirmButtonText: 'Đúng, xóa nó!',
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
                document.getElementById('delete-course-form-' + courseId).submit();
            }
        })
    }
</script>