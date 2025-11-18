<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Announcements') }}
        </h2>
    </x-slot>

    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' rel='stylesheet'>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        .container {
            max-width: 98%;
            max-height: 1100px;
            margin: 20px auto;
            background-color: white;
            border-radius: 2px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 10px;
        }

        .main-content {
            padding: 20px;            
            max-height: 1100px;
            margin-left: 0;
            transition: margin-left 0.3s ease-in-out;
        }
        .overflow {
            overflow-y: auto;
            max-height: 700px;
        }

        /* SweetAlert2 Dark Mode Styles */
        .swal2-popup.dark-mode {
            background: #1f2937 !important;
            color: #e5e7eb !important;
        }

        .swal2-popup.dark-mode .swal2-title {
            color: #f9fafb !important;
        }

        .swal2-popup.dark-mode .swal2-html-container {
            color: #e5e7eb !important;
        }

        .swal2-popup.dark-mode .swal2-icon.swal2-success [class^='swal2-success-line'] {
            background-color: #10b981 !important;
        }

        .swal2-popup.dark-mode .swal2-icon.swal2-success .swal2-success-ring {
            border-color: rgba(16, 185, 129, 0.3) !important;
        }

        .swal2-popup.dark-mode .swal2-icon.swal2-error [class^='swal2-x-mark-line'] {
            background-color: #ef4444 !important;
        }

        .swal2-popup.dark-mode .swal2-timer-progress-bar {
            background: rgba(59, 130, 246, 0.6) !important;
        }
    </style>

    <div class="container mx-auto py-8 mt-5 bg-white dark:bg-gray-800" x-data="{
            showCreateModal: @json($errors->any()),
            showEditModal: false,
            showDeleteModal: false,
            showImageModal: false,
            modalImageSrc: '',
            editing: {
                id: null,
                title: '',
                content: '',
                recipients: [],
                expiration_date: ''
            },
            deletingId: null
        }">

        {{-- Success Message --}}
        @if(Session::has('success'))
            <script>
                document.addEventListener("DOMContentLoaded", function () {
                    const isDark = document.documentElement.classList.contains('dark');
                    
                    Swal.fire({
                        title: 'Success!',
                        text: '{{ Session::get('success') }}',
                        icon: 'success',
                        timer: 2500,
                        showConfirmButton: false,
                        timerProgressBar: true,
                        customClass: {
                            popup: isDark ? 'dark-mode' : ''
                        }
                    });
                });
            </script>
        @endif

        {{-- Error Message --}}
        @if(Session::has('error'))
            <script>
                document.addEventListener("DOMContentLoaded", function () {
                    const isDark = document.documentElement.classList.contains('dark');
                    
                    Swal.fire({
                        title: 'Error!',
                        text: '{{ Session::get('error') }}',
                        icon: 'error',
                        timer: 3000,
                        showConfirmButton: false,
                        timerProgressBar: true,
                        customClass: {
                            popup: isDark ? 'dark-mode' : ''
                        }
                    });
                });
            </script>
        @endif

        <div class="main-content">
            {{-- Header --}}
            <div class="flex justify-between items-center mb-8 bg-white dark:bg-gray-800">
                <h2 class="text-2xl font-bold text-black dark:text-white">Announcements</h2>
                @if(auth()->check() && in_array(auth()->user()->role, ['Admin', 'Super Admin', 'Secretary', 'Supervisor']))
                    <button @click="showCreateModal = true"
                        class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 shadow">
                        Create Announcement
                    </button>
                @endif
            </div>

            {{-- Announcements Grid --}}
            <div class="overflow">
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse ($announcements as $announcement)
                        <div class="border border-gray-600 rounded-xl shadow hover:shadow-lg transition p-6 flex flex-col justify-between bg-white dark:bg-gray-800">
                            <div>
                                <h3 class="text-lg font-semibold text-black dark:text-white">{{ $announcement->title }}</h3>
                                <p class="mt-2 text-black dark:text-white">{{ $announcement->content }}</p>

                                {{-- Clickable Image --}}
                                @if($announcement->image)
                                    <img src="{{ asset($announcement->image) }}"
                                        class="mt-4 w-full h-48 object-cover rounded-lg shadow cursor-pointer"
                                        @click="modalImageSrc='{{ asset($announcement->image) }}'; showImageModal = true">
                                @endif

                                {{-- Creator & Expiration --}}
                                <p class="text-sm text-black dark:text-white mt-2">
                                    <strong>Created By:</strong> {{ $announcement->creator->name ?? 'Unknown' }} <br>
                                    <strong>Expires On:</strong>
                                    {{ $announcement->expiration_date
                                        ? \Carbon\Carbon::parse($announcement->expiration_date)->format('M d, Y')
                                        : 'Never' }}
                                </p>

                                {{-- Recipients --}}
                                <div class="mt-3">
                                    @if(auth()->check() && in_array(auth()->user()->role, ['Admin', 'Super Admin', 'Supervisor', 'Secretary']))
                                        <p class="text-sm text-black dark:text-white">
                                            <strong>Target Roles / Users:</strong>
                                            @foreach($announcement->recipients as $recipient)
                                                <span class="inline-block text-black dark:text-white bg-gray-200 dark:bg-gray-700 px-2 py-1 rounded-full text-xs mr-1 mb-1">
                                                    {{ $recipient->role ?? $recipient->user->name }}
                                                </span>
                                            @endforeach
                                        </p>
                                    @endif
                                </div>
                            </div>

                            {{-- Admin Actions --}}
                            @if(auth()->check() && in_array(auth()->user()->role, ['Admin', 'Super Admin', 'Secretary', 'Supervisor']))
                                <div class="flex justify-end mt-4 space-x-2">
                                    <button @click="
                                        editing.id = {{ $announcement->id }};
                                        editing.title = {{ Js::from($announcement->title) }};
                                        editing.content = {{ Js::from($announcement->content) }};
                                        editing.recipients = {{ Js::from($announcement->recipients->map(fn($r) => $r->user_id ? (string) $r->user_id : $r->role)->toArray()) }};
                                        editing.expiration_date = {{ Js::from($announcement->expiration_date ? \Carbon\Carbon::parse($announcement->expiration_date)->format('Y-m-d') : '') }};
                                        showEditModal = true;
                                        console.log('Editing:', editing);
                                    "  class="bg-green-600 text-white px-4 py-1 rounded-lg hover:bg-green-700 shadow mt-2">
                                        Update
                                    </button>
									<!-- <button @click="deletingId = {{ $announcement->id }}; showDeleteModal = true"
                                            class="bg-red-600 text-white px-4 py-1 rounded-lg hover:bg-red-700 shadow mt-2">
                                        Delete
                                    </button> -->
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-gray-600">No announcements yet.</p>
                    @endforelse
                </div>
            </div>

            {{-- Image Modal --}}
            <div x-show="showImageModal"
                class="fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center z-50 transition-opacity"
                x-transition.opacity.duration.200ms @click.self="showImageModal = false"
                @keydown.escape.window="showImageModal = false">
                <button @click="showImageModal = false"
                    class="absolute top-4 right-4 text-white text-3xl hover:text-gray-300">&times;</button>
                <img :src="modalImageSrc" class="max-h-[90%] max-w-[90%] rounded-lg shadow-lg">
            </div>


            {{-- CREATE MODAL --}}
            <div x-show="showCreateModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" @click.self="showCreateModal = false" @keydown.escape.window="showCreateModal = false" x-transition>
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg w-full max-w-5xl max-h-[90vh] overflow-y-auto">
                    <h2 class="text-xl font-bold mb-6 text-center text-black dark:text-white">Create Announcement</h2>
                    <form action="{{ route('announcement.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-4">
                            <label class="block font-semibold text-black dark:text-white">Title</label>
                            <input type="text" name="title" value="{{ old('title') }}"
                                class="w-full border border-gray-300 p-2 rounded-lg bg-white dark:bg-gray-700 text-black dark:text-white"
                                required>
                        </div>
                        <div class="mb-4">
                            <label class="block font-semibold text-black dark:text-white">Content</label>
                            <textarea name="content" rows="4"
                                class="w-full border border-gray-300 p-2 rounded-lg bg-white dark:bg-gray-700 text-black dark:text-white"
                                required>{{ old('content') }}</textarea>
                        </div>
                        <div class="mb-4">
                            <label class="block font-semibold text-black dark:text-white">Recipients</label>
                            <select name="recipients[]" multiple
                                class="w-full border border-gray-300 p-2 rounded-lg bg-white dark:bg-gray-700 text-black dark:text-white"
                                style="min-height: 150px;">
                                <option value="Super Admin">Super Admin</option>
                                <option value="Admin">Admin</option>
                                <option value="Supervisor">Supervisor</option>
                                <option value="Secretary">Secretary</option>
                                <option value="Faculty">Faculty</option>

                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->role }})</option>
                                @endforeach
                            </select>
                            <p class="text-sm text-gray-500 mt-1">Hold CTRL (or CMD on Mac) to select multiple.</p>
                        </div>
                        <div class="mb-4">
                            <label class="block font-semibold text-black dark:text-white">Expiration Date (optional)</label>
                            <input type="date" name="expiration_date" value="{{ old('expiration_date') }}"
                                class="w-full border border-gray-300 p-2 rounded-lg bg-white dark:bg-gray-700 text-black dark:text-white">
                        </div>
                        <div class="mb-4">
                            <label class="block font-semibold text-black dark:text-white">Upload Image (optional)</label>
                            <input type="file" name="image" accept="image/*"
                                class="w-full p-2 rounded-lg border border-gray-300 text-black dark:text-white">
                        </div>
                        <div class="flex justify-end space-x-2">
                            <button type="button" @click="showCreateModal = false"
                                class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500">Cancel</button>
                            <button type="submit"
                                class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">Create Announcement</button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- EDIT MODAL --}}
            <div x-show="showEditModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" @click.self="showEditModal = false" @keydown.escape.window="showEditModal = false" x-transition>
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg w-full max-w-5xl max-h-[90vh] overflow-y-auto">
                    <h2 class="text-xl font-bold mb-6 text-center text-black dark:text-white">Update Announcement</h2>
                    <form :action="`{{ url('announcement') }}/${editing.id}`" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label class="block font-semibold text-black dark:text-white">Title</label>
                            <input type="text" name="title"
                                class="w-full border border-gray-300 p-2 rounded-lg bg-white dark:bg-gray-700 text-black dark:text-white"
                                x-model="editing.title" required>
                        </div>
                        <div class="mb-4">
                            <label class="block font-semibold text-black dark:text-white">Content</label>
                            <textarea name="content" rows="4"
                                class="w-full border border-gray-300 p-2 rounded-lg bg-white dark:bg-gray-700 text-black dark:text-white"
                                x-model="editing.content" required></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="block font-semibold text-black dark:text-white">Recipients</label>
                            <select name="recipients[]" multiple
                                class="w-full border border-gray-300 p-2 rounded-lg bg-white dark:bg-gray-700 text-black dark:text-white"
                                x-model="editing.recipients" style="min-height: 150px;">
                                <option value="Super Admin">Super Admin</option>
                                <option value="Admin">Admin</option>
                                <option value="Supervisor">Supervisor</option>
                                <option value="Secretary">Secretary</option>
                                <option value="Faculty">Faculty</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->role }})</option>
                                @endforeach
                            </select>
                            <p class="text-sm text-gray-500 mt-1">Hold CTRL (or CMD on Mac) to select multiple.</p>
                        </div>
                        <div class="mb-4">
                            <label class="block font-semibold text-black dark:text-white">Expiration Date (optional)</label>
                            <input type="date" name="expiration_date"
                                class="w-full border border-gray-300 p-2 rounded-lg bg-white dark:bg-gray-700 text-black dark:text-white"
                                x-model="editing.expiration_date">
                        </div>
                        <div class="mb-4">
                            <label class="block font-semibold text-black dark:text-white">Upload New Image (optional)</label>
                            <input type="file" name="image" accept="image/*"
                                class="w-full border border-gray-300 p-2 rounded-lg text-black dark:text-white">
                            <p class="text-sm text-gray-500 mt-1">Leave empty to keep current image.</p>
                        </div>
                        <div class="flex justify-end space-x-2">
                            <button type="button" @click="showEditModal = false"
                                class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500">Cancel</button>
                            <button type="submit"
                                class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">Update Announcement</button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- DELETE MODAL --}}
            <div x-show="showDeleteModal"
                class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
                @click.self="showDeleteModal = false" @keydown.escape.window="showDeleteModal = false" x-transition>
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg w-full max-w-md">
                    <h2 class="text-lg font-bold mb-4 text-black dark:text-white">Delete Announcement</h2>
                    <p class="text-black dark:text-white">Are you sure you want to delete this announcement? This action
                        cannot be undone.</p>
                    <form :action="`{{ url('announcement') }}/${deletingId}`" method="POST" class="mt-4">
                        @csrf
                        @method('DELETE')
                        <div class="flex justify-end space-x-2">
                            <button type="button" @click="showDeleteModal = false"
                                class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500">Cancel</button>
                            <button type="submit"
                                class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700">Delete</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-admin-layout>