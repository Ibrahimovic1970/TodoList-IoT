<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Task Manager Pro</title>

    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine.js - WAJIB DI HEAD -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: { primary: '#0f172a', accent: '#3b82f6', surface: '#ffffff', background: '#f8fafc' }
                }
            }
        }
    </script>

    <style>
        body {
            background-color: #f1f5f9;
        }

        [x-cloak] {
            display: none !important;
        }

        .task-item {
            transition: all 0.2s ease-in-out;
        }

        .task-item:hover {
            transform: translateY(-1px);
        }

        /* Category Selection */
        .category-option {
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .category-option:hover {
            transform: translateY(-2px);
        }

        .category-personal.selected {
            background: #10b981 !important;
            color: white !important;
            border-color: #10b981 !important;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
        }

        .category-work.selected {
            background: #3b82f6 !important;
            color: white !important;
            border-color: #3b82f6 !important;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        }

        .category-urgent.selected {
            background: #f43f5e !important;
            color: white !important;
            border-color: #f43f5e !important;
            box-shadow: 0 4px 12px rgba(244, 63, 94, 0.4);
        }

        /* Modal Animation */
        .modal-enter {
            animation: modalEnter 0.3s ease-out;
        }

        .modal-exit {
            animation: modalExit 0.2s ease-in;
        }

        @keyframes modalEnter {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes modalExit {
            from {
                opacity: 1;
                transform: scale(1);
            }

            to {
                opacity: 0;
                transform: scale(0.95);
            }
        }
    </style>
</head>

<body class="antialiased text-slate-800 py-10 px-4 min-h-screen flex items-start justify-center">

    <!-- WRAPPER DENGAN ALPINE DATA -->
    <div class="w-full max-w-5xl" x-data="appData()">

        <!-- Notification Toast -->
        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)"
                class="fixed top-6 right-6 z-50 bg-slate-800 text-white px-5 py-3 rounded-lg shadow-lg flex items-center gap-3"
                x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2"
                x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-2">
                <i class="fa-solid fa-circle-check text-emerald-400"></i>
                <span class="font-medium text-sm">{{ session('success') }}</span>
            </div>
        @endif

        <!-- Header -->
        <div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Task Manager</h1>
                <p class="text-slate-500 mt-1 font-medium">Kelola produktivitas Anda dengan efisien.</p>
            </div>
            <div class="text-right hidden md:block">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">{{ date('l, d F Y') }}</p>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase">Total Tugas</p>
                    <h3 class="text-2xl font-bold text-slate-800 mt-1">{{ $stats['total'] }}</h3>
                </div>
                <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600">
                    <i class="fa-solid fa-layer-group"></i>
                </div>
            </div>

            <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase">Selesai</p>
                    <h3 class="text-2xl font-bold text-emerald-600 mt-1">{{ $stats['completed'] }}</h3>
                </div>
                <div class="w-10 h-10 rounded-full bg-emerald-50 flex items-center justify-center text-emerald-600">
                    <i class="fa-solid fa-check"></i>
                </div>
            </div>

            <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase">Belum Selesai</p>
                    <h3 class="text-2xl font-bold text-amber-600 mt-1">{{ $stats['pending'] }}</h3>
                </div>
                <div class="w-10 h-10 rounded-full bg-amber-50 flex items-center justify-center text-amber-600">
                    <i class="fa-regular fa-clock"></i>
                </div>
            </div>

            <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase">Penting</p>
                    <h3 class="text-2xl font-bold text-rose-600 mt-1">{{ $stats['urgent'] }}</h3>
                </div>
                <div class="w-10 h-10 rounded-full bg-rose-50 flex items-center justify-center text-rose-600">
                    <i class="fa-solid fa-fire"></i>
                </div>
            </div>
        </div>

        <!-- Main Content Card -->
        <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 overflow-hidden border border-slate-100">

            <!-- Toolbar -->
            <div
                class="p-6 border-b border-slate-100 bg-white flex flex-col lg:flex-row gap-4 justify-between items-center">
                <div class="relative w-full lg:w-96 group">
                    <i
                        class="fa-solid fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-accent transition-colors"></i>
                    <form action="{{ route('todos.index') }}" method="GET">
                        <input type="text" name="search" value="{{ request('search') }}"
                            class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-accent/20 focus:border-accent transition-all text-sm font-medium"
                            placeholder="Cari tugas...">
                    </form>
                </div>

                <div class="flex gap-2 w-full lg:w-auto overflow-x-auto pb-2 lg:pb-0">
                    <a href="{{ route('todos.index') }}"
                        class="px-4 py-2 rounded-lg text-sm font-semibold whitespace-nowrap transition-all {{ !request('filter_category') ? 'bg-slate-900 text-white shadow-md' : 'bg-white text-slate-600 hover:bg-slate-50 border border-slate-200' }}">Semua</a>
                    <a href="{{ route('todos.index', ['filter_category' => 'personal']) }}"
                        class="px-4 py-2 rounded-lg text-sm font-semibold whitespace-nowrap transition-all {{ request('filter_category') == 'personal' ? 'bg-emerald-500 text-white shadow-md shadow-emerald-200' : 'bg-white text-slate-600 hover:bg-slate-50 border border-slate-200' }}">Pribadi</a>
                    <a href="{{ route('todos.index', ['filter_category' => 'work']) }}"
                        class="px-4 py-2 rounded-lg text-sm font-semibold whitespace-nowrap transition-all {{ request('filter_category') == 'work' ? 'bg-blue-500 text-white shadow-md shadow-blue-200' : 'bg-white text-slate-600 hover:bg-slate-50 border border-slate-200' }}">Kerja</a>
                    <a href="{{ route('todos.index', ['filter_category' => 'urgent']) }}"
                        class="px-4 py-2 rounded-lg text-sm font-semibold whitespace-nowrap transition-all {{ request('filter_category') == 'urgent' ? 'bg-rose-500 text-white shadow-md shadow-rose-200' : 'bg-white text-slate-600 hover:bg-slate-50 border border-slate-200' }}">Penting</a>
                </div>
            </div>

            <!-- ADD TASK BUTTON - FIXED WITH DIRECT CLICK -->
            <div class="p-6 bg-slate-50/50 border-b border-slate-100">
                <button type="button" x-on:click="openAddModal()"
                    class="w-full bg-slate-900 hover:bg-slate-800 text-white px-6 py-4 rounded-xl font-semibold transition-all shadow-lg shadow-slate-300/50 hover:shadow-xl hover:shadow-slate-400/50 flex items-center justify-center gap-3 cursor-pointer">
                    <i class="fa-solid fa-plus"></i>
                    <span>Tambah Tugas Baru</span>
                </button>
            </div>

            <!-- Task List -->
            <div class="bg-white min-h-[400px]">
                @if($todos->count() > 0)
                    <ul class="divide-y divide-slate-50">
                        @foreach($todos as $todo)
                            <li class="task-item p-5 flex items-center justify-between group">
                                <div class="flex items-center gap-4 flex-grow">
                                    <form action="{{ route('todos.update', $todo) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="action" value="toggle_complete">
                                        <button type="submit"
                                            class="w-6 h-6 rounded-full border-2 flex items-center justify-center flex-shrink-0 cursor-pointer focus:outline-none focus:ring-4 focus:ring-slate-100 {{ $todo->is_completed ? 'bg-emerald-500 border-emerald-500' : 'bg-white border-slate-300 hover:border-accent' }}">
                                            <i class="fa-solid fa-check text-white text-xs"
                                                style="{{ $todo->is_completed ? '' : 'display:none;' }}"></i>
                                        </button>
                                    </form>

                                    <span
                                        class="{{ $todo->is_completed ? 'line-through text-slate-400' : 'text-slate-700 font-semibold' }} transition-all duration-200 break-all text-sm md:text-base">
                                        {{ $todo->title }}
                                    </span>
                                </div>

                                <div class="flex items-center gap-1 ml-4">
                                    <form action="{{ route('todos.update', $todo) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="action" value="cycle_category">
                                        <button type="submit"
                                            class="px-3 py-1.5 rounded-lg text-xs font-bold border transition-all duration-200 transform hover:scale-105 focus:outline-none flex items-center gap-2 cursor-pointer shadow-sm
                                                    {{ $todo->category === 'personal' ? 'bg-emerald-50 text-emerald-700 border-emerald-100 hover:bg-emerald-100' : '' }}
                                                    {{ $todo->category === 'work' ? 'bg-blue-50 text-blue-700 border-blue-100 hover:bg-blue-100' : '' }}
                                                    {{ $todo->category === 'urgent' ? 'bg-rose-50 text-rose-700 border-rose-100 hover:bg-rose-100' : '' }}"
                                            title="Ganti Kategori">
                                            <span>
                                                @if($todo->category === 'personal') Pribadi
                                                @elseif($todo->category === 'work') Kerja
                                                @elseif($todo->category === 'urgent') Penting
                                                @endif
                                            </span>
                                        </button>
                                    </form>

                                    <form action="{{ route('todos.update', $todo) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="action" value="toggle_bookmark">
                                        <button type="submit"
                                            class="p-2.5 rounded-lg hover:bg-slate-50 transition-colors cursor-pointer {{ $todo->is_bookmarked ? 'text-amber-400' : 'text-slate-300 hover:text-amber-400' }}"
                                            title="Bookmark">
                                            <i class="fa-solid fa-bookmark"></i>
                                        </button>
                                    </form>

                                    <button type="button"
                                        x-on:click="openEditModal({{ $todo->id }}, '{{ addslashes($todo->title) }}')"
                                        class="p-2.5 text-slate-300 hover:text-accent hover:bg-accent/5 rounded-lg transition-colors cursor-pointer"
                                        title="Edit">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>

                                    <form action="{{ route('todos.destroy', $todo) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Hapus tugas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="p-2.5 text-slate-300 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors cursor-pointer"
                                            title="Hapus">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="flex flex-col items-center justify-center py-20 text-center">
                        <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                            <i class="fa-regular fa-clipboard text-3xl text-slate-300"></i>
                        </div>
                        <h3 class="text-slate-900 font-bold text-lg">Tidak ada tugas</h3>
                        <p class="text-slate-500 text-sm mt-1">Klik tombol "Tambah Tugas Baru" untuk memulai.</p>
                    </div>
                @endif
            </div>

            <!-- Footer Info -->
            <div
                class="bg-slate-50 px-6 py-4 border-t border-slate-100 flex justify-between items-center text-xs text-slate-500">
                <span>Data dihitung oleh PHP dari database</span>
                <div class="flex gap-4">
                    <span class="flex items-center gap-1">
                        <div class="w-2 h-2 rounded-full bg-emerald-500"></div> Pribadi
                    </span>
                    <span class="flex items-center gap-1">
                        <div class="w-2 h-2 rounded-full bg-blue-500"></div> Kerja
                    </span>
                    <span class="flex items-center gap-1">
                        <div class="w-2 h-2 rounded-full bg-rose-500"></div> Penting
                    </span>
                </div>
            </div>
        </div>

        <div class="text-center mt-10 text-slate-400 text-xs font-medium">
            &copy; {{ date('Y') }} Task Manager Pro. Built with Laravel PHP.
        </div>

        <!-- ADD TASK MODAL - FIXED -->
        <div x-show="addModalOpen" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

            <!-- Backdrop -->
            <div x-show="addModalOpen" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0" class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm"
                x-on:click="closeAddModal()"></div>

            <!-- Modal Content -->
            <div x-show="addModalOpen" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden">

                <div
                    class="px-6 py-4 border-b border-slate-100 bg-gradient-to-r from-slate-50 to-white flex justify-between items-center">
                    <div>
                        <h3 class="font-bold text-slate-800 text-lg">
                            <i class="fa-solid fa-square-plus mr-2 text-emerald-500"></i>Tambah Tugas Baru
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">Isi detail tugas Anda di bawah</p>
                    </div>
                    <button x-on:click="closeAddModal()"
                        class="text-slate-400 hover:text-slate-600 transition-colors p-2 hover:bg-slate-100 rounded-lg">
                        <i class="fa-solid fa-times text-lg"></i>
                    </button>
                </div>

                <form action="{{ route('todos.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="category" x-model="selectedCategory" id="category-input">

                    <div class="p-6 space-y-5">
                        <!-- Title Input -->
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                <i class="fa-solid fa-pen mr-1 text-slate-400"></i>Judul Tugas
                            </label>
                            <input type="text" name="title" x-model="taskTitle" required maxlength="255"
                                class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all font-medium"
                                placeholder="Contoh: Membuat website komunitas">
                            <p class="text-xs text-slate-400 mt-1">Maksimal 255 karakter</p>
                        </div>

                        <!-- Category Selection -->
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-3">
                                <i class="fa-solid fa-tags mr-1 text-slate-400"></i>Kategori
                            </label>
                            <div class="grid grid-cols-3 gap-3">
                                <div x-on:click="selectCategory('personal')"
                                    :class="selectedCategory === 'personal' ? 'category-personal selected' : 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100'"
                                    class="category-option category-personal p-4 rounded-xl border-2 flex flex-col items-center justify-center gap-2">
                                    <i class="fa-solid fa-user text-xl"></i>
                                    <span class="text-xs font-bold">Pribadi</span>
                                </div>

                                <div x-on:click="selectCategory('work')"
                                    :class="selectedCategory === 'work' ? 'category-work selected' : 'bg-blue-50 text-blue-700 border-blue-200 hover:bg-blue-100'"
                                    class="category-option category-work p-4 rounded-xl border-2 flex flex-col items-center justify-center gap-2">
                                    <i class="fa-solid fa-briefcase text-xl"></i>
                                    <span class="text-xs font-bold">Kerja</span>
                                </div>

                                <div x-on:click="selectCategory('urgent')"
                                    :class="selectedCategory === 'urgent' ? 'category-urgent selected' : 'bg-rose-50 text-rose-700 border-rose-200 hover:bg-rose-100'"
                                    class="category-option category-urgent p-4 rounded-xl border-2 flex flex-col items-center justify-center gap-2">
                                    <i class="fa-solid fa-fire text-xl"></i>
                                    <span class="text-xs font-bold">Penting</span>
                                </div>
                            </div>
                            <p class="text-xs text-slate-400 mt-2">
                                <i class="fa-solid fa-info-circle mr-1"></i>
                                Kategori dapat diubah nanti setelah tugas dibuat
                            </p>
                        </div>
                    </div>

                    <div class="px-6 py-4 bg-slate-50 flex justify-end gap-3 border-t border-slate-100">
                        <button type="button" x-on:click="closeAddModal()"
                            class="px-5 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-200 rounded-xl transition-colors">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-5 py-2.5 text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-lg shadow-emerald-200 transition-all flex items-center gap-2">
                            <i class="fa-solid fa-check"></i>
                            <span>Buat Tugas</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- EDIT MODAL -->
        <div x-show="editModalOpen" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

            <div x-show="editModalOpen" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0" class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm"
                x-on:click="closeEditModal()"></div>

            <div x-show="editModalOpen" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">

                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                    <h3 class="font-bold text-slate-800">Edit Tugas</h3>
                    <button x-on:click="closeEditModal()" class="text-slate-400 hover:text-slate-600">
                        <i class="fa-solid fa-times"></i>
                    </button>
                </div>

                <div class="p-6">
                    <input type="text" x-model="editTitle" @keydown.enter="submitEdit()"
                        class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-accent/20 focus:border-accent transition-all"
                        placeholder="Judul baru...">
                </div>

                <div class="px-6 py-4 bg-slate-50 flex justify-end gap-3">
                    <button x-on:click="closeEditModal()"
                        class="px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-200 rounded-lg transition-colors">Batal</button>
                    <button x-on:click="submitEdit()"
                        class="px-4 py-2 text-sm font-medium text-white bg-slate-900 hover:bg-slate-800 rounded-lg shadow-lg transition-all">Simpan</button>
                </div>
            </div>
        </div>

    </div>

    <!-- JAVASCRIPT - ALPINE DATA FUNCTION -->
    <script>
        function appData() {
            return {
                addModalOpen: false,
                editModalOpen: false,
                taskTitle: '',
                selectedCategory: 'personal',
                editId: null,
                editTitle: '',

                openAddModal() {
                    console.log('Opening Add Modal');
                    this.taskTitle = '';
                    this.selectedCategory = 'personal';
                    this.addModalOpen = true;
                },

                closeAddModal() {
                    this.addModalOpen = false;
                },

                selectCategory(cat) {
                    console.log('Selected category:', cat);
                    this.selectedCategory = cat;
                },

                openEditModal(id, title) {
                    console.log('Opening Edit Modal:', id, title);
                    this.editId = id;
                    this.editTitle = title;
                    this.editModalOpen = true;
                },

                closeEditModal() {
                    this.editModalOpen = false;
                },

                submitEdit() {
                    if (!this.editTitle || this.editTitle.trim() === '') {
                        alert('Judul tidak boleh kosong!');
                        return;
                    }

                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '/todos/' + this.editId + '?_method=PUT';

                    form.innerHTML = `
                        <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]').content}">
                        <input type="hidden" name="action" value="update_title">
                        <input type="hidden" name="title" value="${this.editTitle}">
                    `;

                    document.body.appendChild(form);
                    form.submit();
                }
            }
        }

        // Debug: Check if Alpine is loaded
        document.addEventListener('alpine:initialized', () => {
            console.log('✅ Alpine.js initialized successfully');
        });
    </script>

</body>

</html>