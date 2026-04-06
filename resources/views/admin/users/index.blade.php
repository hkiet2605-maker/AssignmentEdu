<x-app-layout>
    <div x-data="{ 
        openModal: false, 
        openAddModal: false,
        selectedTeacher: '', 
        teacherCourses: [] 
    }" class="p-6">
        
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-3xl font-black text-white tracking-tight">
                    Quản lý {{ $role === 'teacher' ? 'Giáo viên' : 'Học sinh' }}
                </h2>
                <p class="text-slate-400 mt-1">Danh sách tài khoản trong hệ thống</p>
            </div>

            <button @click="openAddModal = true" 
                class="bg-indigo-600 hover:bg-indigo-500 text-white px-6 py-3 rounded-xl font-bold flex items-center gap-2 transition-all shadow-lg shadow-indigo-500/20 active:scale-95">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Thêm {{ $role === 'teacher' ? 'Giáo viên' : 'Học sinh' }}
            </button>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-3xl overflow-hidden shadow-2xl">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-800/50 text-slate-400 text-xs uppercase tracking-widest">
                    <tr>
                        <th class="px-6 py-5 font-bold">Họ và tên</th>
                        <th class="px-6 py-5 font-bold">Email</th>
                        <th class="px-6 py-5 text-center font-bold">Khóa học</th>
                        <th class="px-6 py-5 text-right font-bold">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @foreach($users as $user)
                    <tr class="hover:bg-slate-800/40 transition-colors group">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 bg-slate-700 rounded-full flex items-center justify-center text-white font-bold text-sm">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <span class="text-white font-semibold">{{ $user->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 italic text-slate-400">{{ $user->email }}</td>
                        <td class="px-6 py-4 text-center">
                            <button 
                                @click="
                                    openModal = true; 
                                    selectedTeacher = '{{ $user->name }}'; 
                                    teacherCourses = {{ $user->coursesAsTeacher->map(fn($c) => ['name' => $c->name])->toJson() }};
                                "
                                class="px-4 py-1.5 bg-indigo-500/10 text-indigo-400 rounded-lg border border-indigo-500/20 hover:bg-indigo-500 hover:text-white transition-all text-xs font-bold"
                            >
                                Xem lớp ({{ $user->coursesAsTeacher->count() }})
                            </button>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-3">
                                <button class="text-slate-400 hover:text-white transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </button>
                                
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa người dùng này?')">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-400 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="p-6 bg-slate-900 border-t border-slate-800 pagination-dark">
                {{ $users->appends(['role' => $role])->links() }}
            </div>
        </div>

        <div x-show="openModal" x-transition class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm" style="display: none;">
            <div @click.away="openModal = false" class="bg-slate-900 border border-slate-800 w-full max-w-md rounded-3xl shadow-2xl overflow-hidden">
                <div class="p-6 border-b border-slate-800 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-white">Lớp học của <span x-text="selectedTeacher" class="text-indigo-400"></span></h3>
                    <button @click="openModal = false" class="text-slate-500 hover:text-white text-2xl">&times;</button>
                </div>
                <div class="p-6 space-y-3">
                    <template x-for="course in teacherCourses" :key="course.name">
                        <div class="p-4 bg-slate-800/50 rounded-xl border border-slate-700 text-slate-200 font-medium">
                            <span x-text="course.name"></span>
                        </div>
                    </template>
                    <template x-if="teacherCourses.length === 0">
                        <p class="text-center text-slate-500 italic">Chưa phụ trách lớp nào.</p>
                    </template>
                </div>
                <div class="p-4 bg-slate-800/20 text-center">
                    <button @click="openModal = false" class="w-full py-2.5 bg-slate-800 hover:bg-slate-700 text-white rounded-xl font-bold transition">Đóng</button>
                </div>
            </div>
        </div>

        <div x-show="openAddModal" x-transition class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm" style="display: none;">
            <div @click.away="openAddModal = false" class="bg-slate-900 border border-slate-800 w-full max-w-md rounded-3xl shadow-2xl overflow-hidden">
                <form action="{{ route('admin.users.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="role" value="{{ $role }}">
                    
                    <div class="p-6 border-b border-slate-800">
                        <h3 class="text-lg font-bold text-white">Thêm {{ $role === 'teacher' ? 'Giáo viên' : 'Học sinh' }} mới</h3>
                    </div>
                    
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Họ và tên</label>
                            <input type="text" name="name" required class="w-full bg-slate-800 border-slate-700 rounded-xl text-white focus:ring-indigo-500 focus:border-indigo-500 shadow-inner">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Email</label>
                            <input type="email" name="email" required class="w-full bg-slate-800 border-slate-700 rounded-xl text-white focus:ring-indigo-500 focus:border-indigo-500 shadow-inner">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Mật khẩu mặc định</label>
                            <input type="password" name="password" required minlength="8" class="w-full bg-slate-800 border-slate-700 rounded-xl text-white focus:ring-indigo-500 focus:border-indigo-500 shadow-inner">
                        </div>
                    </div>

                    <div class="p-6 bg-slate-800/20 flex gap-3">
                        <button type="button" @click="openAddModal = false" class="flex-1 py-3 bg-slate-800 text-white rounded-xl font-bold hover:bg-slate-700 transition">Hủy</button>
                        <button type="submit" class="flex-1 py-3 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl font-bold shadow-lg shadow-indigo-500/20 transition active:scale-95">Lưu lại</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Thành công!',
            text: "{{ session('success') }}",
            timer: 2500,
            showConfirmButton: false,
            background: '#0f172a',
            color: '#ffffff'
        });
    </script>
    @endif

    @if($errors->any())
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Lỗi rồi!',
            text: "{{ $errors->first() }}",
            background: '#0f172a',
            color: '#ffffff'
        });
    </script>
    @endif

    <style>
        .pagination-dark nav div:first-child span, 
        .pagination-dark nav div:first-child a {
            @apply border-slate-800 bg-slate-900 text-slate-400 !important;
        }
        .pagination-dark .relative.z-0.inline-flex.shadow-sm.rounded-md span[aria-current="page"] span {
            @apply bg-indigo-600 border-indigo-600 text-white !important;
        }
        .pagination-dark .relative.z-0.inline-flex.shadow-sm.rounded-md a,
        .pagination-dark .relative.z-0.inline-flex.shadow-sm.rounded-md span {
            @apply bg-slate-900 border-slate-800 text-slate-400 !important;
        }
    </style>
</x-app-layout>