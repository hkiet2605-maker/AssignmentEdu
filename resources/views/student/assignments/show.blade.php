<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('student.courses.show', $course->id) }}" class="text-slate-400 hover:text-emerald-600 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <div>
                <p class="text-[10px] font-black text-emerald-600 uppercase tracking-widest mb-1">Chi tiết bài tập</p>
                <h2 class="font-black text-2xl text-slate-800 leading-tight">Nộp bài làm</h2>
            </div>
        </div>
    </x-slot>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white p-10 rounded-3xl shadow-sm border border-slate-100">
                    <h1 class="text-3xl font-black text-slate-900 mb-6">{{ $assignment->title }}</h1>
                    <div class="flex items-center gap-4 mb-8 pb-8 border-b border-slate-100">
                        <span class="bg-rose-50 text-rose-600 px-4 py-1.5 rounded-full text-xs font-black uppercase tracking-widest border border-rose-100">
                            Deadline: {{ $assignment->deadline->format('H:i - d/m/Y') }}
                        </span>
                    </div>
                    <div class="prose prose-emerald max-w-none text-slate-600 leading-relaxed text-lg">
                        {!! nl2br(e($assignment->description)) !!}
                    </div>
                </div>
            </div>

            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white p-8 rounded-3xl shadow-xl border border-emerald-100 sticky top-8">
                    <h3 class="text-xl font-black text-slate-800 mb-6 flex items-center gap-2 uppercase tracking-tighter">
                        <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        Trạng thái bài làm
                    </h3>

                    @if(session('success'))
                        <div class="mb-6 p-4 bg-emerald-50 text-emerald-700 rounded-2xl text-sm font-bold border border-emerald-100 animate-pulse">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($submission)
                        <div class="space-y-4">
                            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                                <div class="flex items-center justify-between mb-4 pb-4 border-b border-slate-50">
                                    <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest">Kết quả</h3>
                                    @if($submission->grade !== null)
                                        <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded">ĐÃ CHẤM</span>
                                    @else
                                        <span class="text-[10px] font-bold text-amber-600 bg-amber-50 px-2 py-0.5 rounded animate-pulse">CHỜ CHẤM</span>
                                    @endif
                                </div>

                                @if($submission->grade !== null)
                                    <div class="space-y-4">
                                        <div class="flex items-baseline gap-1">
                                            <span class="text-4xl font-black text-slate-800">{{ number_format($submission->grade, 1) }}</span>
                                            <span class="text-sm font-bold text-slate-400">/ 10 điểm</span>
                                        </div>
                                        @if($submission->feedback)
                                            <div class="bg-slate-50 p-3 rounded-xl border border-slate-100">
                                                <p class="text-xs text-slate-600 leading-relaxed">
                                                    <span class="font-bold text-slate-400 uppercase text-[9px] block mb-1">Nhận xét:</span>
                                                    {{ $submission->feedback }}
                                                </p>
                                            </div>
                                        @endif
                                    </div>
                                @else
                                    <p class="text-xs text-slate-400 italic">Bài làm của bạn đã được gửi thành công. Vui lòng đợi giảng viên chấm điểm.</p>
                                @endif

                                <div class="mt-4 pt-4 border-t border-slate-50 flex items-center justify-between">
                                    <div class="flex items-center gap-2 overflow-hidden">
                                        <svg class="w-4 h-4 text-slate-300 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                        <span class="text-[10px] font-medium text-slate-500 truncate" title="{{ basename($submission->file_path) }}">
                                            {{ basename($submission->file_path) }}
                                        </span>
                                    </div>
                                    @if($submission->isLate())
                                        <span class="text-[9px] font-black text-rose-500 uppercase ml-2">Nộp muộn</span>
                                    @endif
                                </div>
                            </div>

                            @if($submission->grade === null)
                                <form id="delete-submission-form" action="{{ route('student.submissions.destroy', $submission->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDelete()" class="w-full py-3 text-slate-400 hover:text-rose-500 font-bold text-[11px] uppercase tracking-widest transition flex items-center justify-center gap-2 border border-dashed border-slate-200 rounded-2xl hover:border-rose-200 hover:bg-rose-50">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        Hủy bài & nộp lại
                                    </button>
                                </form>
                            @endif
                        </div>
                    @else
                        @php $isPastDeadline = now()->gt($assignment->deadline); @endphp

                        @if($isPastDeadline)
                            <div class="bg-slate-50 p-8 rounded-3xl border-2 border-dashed border-slate-200 text-center">
                                <div class="mx-auto w-12 h-12 bg-white shadow-sm rounded-full flex items-center justify-center text-rose-400 mb-4">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <h4 class="text-xs font-black text-slate-800 uppercase tracking-widest">Đã hết hạn nộp</h4>
                                <p class="text-[10px] text-slate-400 mt-1 italic">Bạn không thể nộp bài này nữa.</p>
                                <button disabled class="w-full py-4 bg-slate-100 text-slate-300 rounded-2xl font-black uppercase tracking-widest text-[10px] mt-6 cursor-not-allowed">Khóa nộp bài</button>
                            </div>
                        @else
                            <form action="{{ route('student.assignments.submit', $assignment->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                                @csrf
                                <div id="dropzone" class="border-2 border-dashed border-slate-200 rounded-3xl p-10 text-center hover:border-emerald-400 hover:bg-emerald-50/30 transition cursor-pointer relative group">
                                    <input type="file" name="file" id="file-input" class="absolute inset-0 opacity-0 cursor-pointer z-10" required>
                                    
                                    <div id="upload-placeholder" class="space-y-3 relative z-0">
                                        <div class="mx-auto w-16 h-16 bg-white shadow-sm rounded-full flex items-center justify-center text-slate-400 group-hover:text-emerald-500 group-hover:scale-110 transition duration-300">
                                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                                        </div>
                                        <div class="space-y-1">
                                            <p class="text-sm font-black text-slate-700 uppercase tracking-tighter">Chọn file từ thiết bị</p>
                                            <p class="text-[10px] text-slate-400 font-bold">PDF, DOCX, ZIP, PNG (Tối đa 10MB)</p>
                                        </div>
                                    </div>

                                    <div id="file-preview" class="hidden space-y-3 relative z-0 animate-fadeIn">
                                        <div class="mx-auto w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center text-emerald-600">
                                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        </div>
                                        <div class="space-y-1">
                                            <p id="file-name-display" class="text-sm font-black text-emerald-700 break-all px-4"></p>
                                            <p class="text-[10px] text-emerald-500 font-bold uppercase">Sẵn sàng để gửi</p>
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" class="w-full py-4 bg-emerald-600 text-white rounded-2xl font-black uppercase tracking-widest hover:bg-emerald-700 shadow-lg shadow-emerald-100 transition active:scale-95 flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    Gửi bài tập ngay
                                </button>
                            </form>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        // Xử lý nộp file preview
        const fileInput = document.getElementById('file-input');
        if (fileInput) {
            fileInput.addEventListener('change', function(e) {
                const placeholder = document.getElementById('upload-placeholder');
                const preview = document.getElementById('file-preview');
                const nameDisplay = document.getElementById('file-name-display');
                const dropzone = document.getElementById('dropzone');

                if (this.files && this.files[0]) {
                    const file = this.files[0];
                    placeholder.classList.add('hidden');
                    preview.classList.remove('hidden');
                    nameDisplay.innerText = file.name;
                    
                    // Đổi style dropzone để biết đã có file
                    dropzone.classList.remove('border-slate-200');
                    dropzone.classList.add('border-emerald-400', 'bg-emerald-50/50');
                }
            });
        }

        function confirmDelete() {
            Swal.fire({
                title: 'Bạn có chắc chắn?',
                text: "Bài nộp hiện tại sẽ bị xóa vĩnh viễn để bạn có thể tải lên file mới!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#f43f5e',
                confirmButtonText: 'Đồng ý, xóa ngay!',
                cancelButtonText: 'Hủy bỏ',
                customClass: {
                    popup: 'rounded-3xl shadow-2xl border-none',
                    title: 'font-black text-slate-800',
                    confirmButton: 'rounded-xl px-6 py-3 font-bold',
                    cancelButton: 'rounded-xl px-6 py-3 font-bold'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-submission-form').submit();
                }
            })
        }
    </script>

    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fadeIn {
            animation: fadeIn 0.3s ease-out forwards;
        }
    </style>
</x-app-layout>