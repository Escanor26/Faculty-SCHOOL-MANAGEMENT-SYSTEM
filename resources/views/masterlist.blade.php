<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Student Masterlist') }}
        </h2>
    </x-slot>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        .container {
            max-width: 98%;
            margin: 2 auto;
            background-color: white;
            border-radius: 2px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            transition: opacity 300ms;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        thead {
            position: sticky;
            top: 0;
        }
        th, td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            font-weight: bold;
        }
        .table-container {
            max-height: 600px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            overflow-y: auto;
        }
        .search-input, .filter-select {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        .search-input:focus, .filter-select:focus {
            outline: none;
            border-color: rgba(7, 2, 2, 0.38);
        }
        .export-dropdown {
            position: relative;
            display: inline-block;
        }
        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #f9f9f9;
            min-width: 200px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1;
            right: 0;
            border-radius: 4px;
        }
        .dropdown-content a {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
        }
        .dropdown-content a:hover {
            background-color: #f1f1f1;
        }
        .show {
            display: block;
        }

        .table-container table tr:hover {
            background: inherit !important;
        }
    </style>
  <div class="container m-5 bg-white dark:bg-gray-800 rounded-lg shadow"
        x-data="{ openRow: null, searchQuery: '', selectedSection: '', showExportDropdown: false }">

        @if (session('success'))
            <script>
                document.addEventListener("DOMContentLoaded", function () {
                    Swal.fire({
                        title: 'Success!',
                        text: '{{ Session::get('success') }}',
                        icon: 'success',
                        confirmButtonText: 'OK',
                        timer: 3000,
                        timerProgressBar: true,
                    });
                });
            </script>
        @endif

        @if(Session::has('error'))
            <script>
                document.addEventListener("DOMContentLoaded", function () {
                    Swal.fire({
                        title: 'Error!',
                        text: '{{ Session::get('error') }}',
                        icon: 'error',
                        confirmButtonText: 'OK',
                        timer: 4000,
                        timerProgressBar: true,
                    });
                });
            </script>
        @endif


        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-black dark:text-white">Student Masterlist</h2>

            <div class="flex space-x-2">
                <!-- Export Dropdown -->
                <!--<div class="relative">
                    <button @click="showExportDropdown = !showExportDropdown"
                        class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700 transition flex items-center">
                        Export All Data
                        <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    
                    <div x-show="showExportDropdown" x-transition
                        @click.away="showExportDropdown = false"
                        class="absolute right-0 mt-2 w-64 bg-white rounded-md shadow-lg border border-gray-200 z-50">
                        <a href="{{ route('masterlist.export.section') }}"
                           class="block px-4 py-3 text-sm text-gray-700 hover:bg-white">
                            📄 Export My Sections
                        </a>
                    </div> 
                </div> -->

                <!-- Refresh -->
                <a href="{{ route('masterlist.refresh') }}"
                   class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
                    Refresh Data
                </a>
            </div>
        </div>

        <!-- Section Filter (Faculty Only) -->
        @if(auth()->user()->role === 'Faculty')
            <div class="mb-6 bg-gray-50 p-4 rounded-lg dark:bg-gray-800 shadow">
                <label class="block text-sm font-medium text-gray-700 mb-1 dark:text-white">Section</label>
                <select x-model="selectedSection"
                    class="filter-select w-full bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white">
                    <option value="">My Sections</option>
                    @php
                        $mySections = $sections->filter(function($section) use ($masterlists) {
                            return $masterlists->where('teacher_name', auth()->user()->name)
                                               ->pluck('section')
                                               ->contains($section);
                        });
                    @endphp
                    @foreach($mySections as $section)
                        <option value="{{ $section }}">{{ $section }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        <!-- Summary -->
        <div class="mt-8 bg-gray-50 p-4 rounded dark:bg-gray-800 shadow">
            <h3 class="font-bold text-lg mb-2">Summary</h3>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-3 text-center">
                <div class="bg-white p-3 dark:bg-gray-800 text-black dark:text-white">
                    <div class="text-2xl font-bold text-green-600">{{ $masterlists->where('teacher_name', auth()->user()->name)->pluck('section')->unique()->count() }}</div>
                    <div class="text-sm">Sections</div>
                </div>
                <div class="bg-white p-3 dark:bg-gray-800 text-black dark:text-white">
                    <div class="text-2xl font-bold text-purple-600">{{ $masterlists->where('teacher_name', auth()->user()->name)->pluck('subject')->unique()->count() }}</div>
                    <div class="text-sm">Subjects</div>
                </div>
                <div class="bg-white p-3 dark:bg-gray-800 text-black dark:text-white">
                    <div class="text-2xl font-bold text-orange-600">{{ $masterlists->where('teacher_name', auth()->user()->name)->pluck('group_key')->unique()->count() }}</div>
                    <div class="text-sm">My Classes</div>
                </div>
            </div>
        </div>

        <!-- Faculty Table -->
        @php
            $facultyMasterlists = $masterlists->where('teacher_name', auth()->user()->name);
            // Group by section|subject|teacher to keep different subjects separate
            $sectionGroups = $facultyMasterlists->groupBy('group_key');
        @endphp

        <div class="mb-4 flex justify-between items-center mt-6">
            <h3 class="text-lg font-semibold">My Students</h3>
        </div>

        @forelse ($sectionGroups as $groupKey => $groupMasterlists)
            @php
                $first = $groupMasterlists->first();
                $section = $first->section;
                $subject = $first->subject;
                $teacherName = $first->teacher_name;
            @endphp
            
            <div x-show="selectedSection === '' || selectedSection === '{{ $section }}'"
                class="mb-6 border border-gray-300 rounded bg-white shadow dark:bg-gray-800">

                <div class="bg-green-50 p-4 flex justify-between items-center dark:bg-gray-800 cursor-pointer"
                    @click="openRow === '{{ $groupKey }}' ? openRow = null : openRow = '{{ $groupKey }}'">
                    <div>
                        <h4 class="font-medium text-lg">{{ $section }} — {{ $subject }}</h4>
                        <p class="text-sm">{{ $teacherName }} | {{ $groupMasterlists->count() }} students</p>
                    </div>
                    <div class="flex items-center space-x-2">
                        <!--<a href="{{ route('masterlist.export.section.specific', ['section' => $section, 'teacher' => $teacherName]) }}"
                           class="bg-purple-600 text-white px-3 py-1 rounded hover:bg-purple-700 transition text-sm flex items-center">
                             Download
                        </a> -->
                        <span class="text-gray-500" x-show="openRow !== '{{ $groupKey }}'">▼</span>
                        <span class="text-gray-500" x-show="openRow === '{{ $groupKey }}'">▲</span>
                    </div>
                </div>

                <div x-show="openRow === '{{ $groupKey }}'" x-transition class="p-4 dark:bg-gray-800">
                    <div class="table-container">
                        <table class="w-full">
                            <thead class="bg-blue-600 dark:bg-blue-700 text-white">
                                <tr>
                                    <th>Student Number</th>
                                    <th>Full Name</th>
                                    <th>Subject</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($groupMasterlists as $masterlist)
                                    <tr>
                                        <td>{{ $masterlist->student_id }}</td>
                                        <td class="font-medium">{{ $masterlist->fullname }}</td>
                                        <td>{{ $masterlist->subject }}</td>
                                        <td>
                                            <span class="px-2 py-1 rounded-full text-xs {{ $masterlist->status === 'Active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ $masterlist->status }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center text-gray-500 py-8">
                <p>No students found. <a href="{{ route('masterlist.refresh') }}" class="text-blue-600 hover:underline">Refresh data</a>.</p>
            </div>
        @endforelse
    </div>

    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const successMessage = @json(session('success'));
        const errorMessage = @json(session('error'));
        const isDarkMode = document.documentElement.classList.contains('dark');

        const baseOptions = {
            confirmButtonText: 'OK',
            timerProgressBar: true,
            customClass: {
                popup: 'rounded-lg shadow-lg',
                confirmButton: 'bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700',
            },
            buttonsStyling: false,
            background: isDarkMode ? '#1f2937' : '#fff',  // Tailwind dark: bg-gray-800
            color: isDarkMode ? '#f9fafb' : '#000',       // Tailwind light/dark text
        };

        if (successMessage) {
            Swal.fire({
                ...baseOptions,
                title: 'Success!',
                text: successMessage,
                icon: 'success',
                timer: 3000
            });
        }

        if (errorMessage) {
            Swal.fire({
                ...baseOptions,
                title: 'Error!',
                text: errorMessage,
                icon: 'error',
                timer: 4000
            });
        }
    });
</script>

</x-admin-layout>