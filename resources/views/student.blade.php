<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">{{ __('Student') }}</h2>
    </x-slot>

    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>

    <style>
        /* Hide until Alpine is ready */
        [x-cloak] { display: none !important; }

        .container {
            max-width: 98%;
            margin: 2 auto;
            border-radius: 2px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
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
            z-index: 1;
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
        .form-group {
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }
        .form-group label {
            width: 120px;
            font-size: 16px;
            color: #555;
            margin-right: 10px;
        }
        .form-control {
            width: 80%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            color: #333;
        }
        .form-control1 {
            width: 400px;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            color: #333;
        }
        .actions-column {
            width: 80px;
            text-align: center;
        }
        /* Optional: lock body scroll when modal open */
        body.modal-open {
            overflow: hidden;
        }
    </style>

    <div class="container m-5 bg-gray-100 dark:bg-gray-800 rounded-lg shadow"
         x-data="studentData">

        @if(session('success'))
            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    showSwal({
                        title: 'Success!',
                        text: '{{ session('success') }}',
                        icon: 'success',
                        confirmButtonText: 'OK',
                        timer: 3000,
                        timerProgressBar: true
                    });
                });
            </script>
        @endif
        @if(session('error'))
            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    showSwal({
                        title: 'Error!',
                        text: '{{ session('error') }}',
                        icon: 'error',
                        confirmButtonText: 'OK',
                        timer: 3000,
                        timerProgressBar: true
                    });
                });
            </script>
        @endif

        <h2 class="text-xl font-bold mb-6">Student Grade</h2>
        <div class="flex justify-end mb-4">
            <a href="{{ route('students.refresh') }}"
               class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
               Refresh Data
            </a>
        </div>

        @isset($students)
            @php
                $collection = collect($students);
                $grouped = $collection->groupBy(function ($s) {
                    $section = $s->section ?? '';
                    $subject = $s->subject ?? '';
                    $teacher = $s->teacher_name ?? '';
                    return trim($section) . '|' . trim($subject) . '|' . trim($teacher);
                });
            @endphp

            @forelse($grouped as $groupKey => $list)
                @php
                    $first = $list->first();
                    $section = $first->section ?? '';
                    $subject = $first->subject ?? '';
                    $teacher = $first->teacher_name ?? '';
                    $scheduleId = $first->schedule_id ?? '';
                @endphp

                <div class="border rounded mb-4 bg-white dark:bg-gray-800 shadow">
                    <div class="p-4 flex justify-between items-center cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-700"
                         @click="toggleRow('{{ $groupKey }}')">
                        <div>
                            <h4 class="font-medium text-gray-900 dark:text-gray-100">{{ $section }} — {{ $subject }}</h4>
                            <p class="text-sm text-gray-600 dark:text-gray-300">{{ $teacher }} | {{ $list->count() }} students</p>
                        </div>
                        <div class="text-xl">
                            <span x-show="!isRowOpen('{{ $groupKey }}')" x-transition x-cloak>▼</span>
                            <span x-show="isRowOpen('{{ $groupKey }}')" x-transition x-cloak>▲</span>
                        </div>
                    </div>

                    <div x-show="isRowOpen('{{ $groupKey }}')" x-transition.duration.300ms x-cloak class="p-4">
                        <div class="table-container">
                            <table>
                                <thead class="bg-blue-600 dark:bg-blue-700 text-white">
                                    <tr>
                                        <th>Student Number</th>
                                        <th>Full Name</th>
                                        <th>Status</th>
                                        <th>Preliminaries</th>
                                        <th>Midterms</th>
                                        <th>Finals</th>
                                        <th>Final Grade</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($list as $student)
                                        <tr>
                                            <td>{{ $student->student_id }}</td>
                                            <td>{{ $student->fullname }}</td>
                                            <td>
                                                <span class="px-2 py-1 rounded-full text-xs {{ $student->status === 'Active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                    {{ $student->status }}
                                                </span>
                                            </td>
                                            <td>{{ $student->preliminaries }}</td>
                                            <td>{{ $student->midterms }}</td>
                                            <td>{{ $student->finals }}</td>
                                            <td>{{ $student->final_grade }}</td>
                                            <td class="actions-column">
                                                @if(auth()->user()->role === 'Faculty')
                                                    <button class="bg-green-500 text-white px-2 py-1 rounded"
                                                        @click="openEditModal({
                                                            student_id: '{{ $student->student_id }}',
                                                            original_id: '{{ $student->original_id ?? $student->student_id }}',
                                                            fullname: '{{ addslashes($student->fullname) }}',
                                                            status: '{{ $student->status }}',
                                                            preliminaries: '{{ $student->preliminaries }}',
                                                            midterms: '{{ $student->midterms }}',
                                                            finals: '{{ $student->finals }}',
                                                            final_grade: '{{ $student->final_grade }}',
                                                            schedule_id: '{{ $student->schedule_id ?? '' }}'
                                                        })">
                                                        Update
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            @empty
                <div>No sections found.</div>
            @endforelse

        @else
            <div>No student data.</div>
        @endisset

        {{-- Edit Modal (for Faculty) --}}
        @if(auth()->user()->role === 'Faculty')
            <template x-teleport="body">
                <div x-show="showEditModal"
                     x-transition.opacity.duration.300ms
                     x-cloak
                     class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm flex items-center justify-center z-50"
                     @click.self="closeEditModal()">
                    <div x-show="showEditModal"
                         x-transition.scale.duration.300ms
                         class="bg-white p-6 rounded-lg shadow-lg w-[90%] max-w-4xl mx-auto bg-gray-100 dark:bg-gray-800 text-black dark:text-white"
                         @click.stop>
                        <h3 class="text-lg font-bold mb-4">Edit Student Information</h3>

                        <form :action="'/students/' + editingStudent" method="POST" id="updateForm">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label class="font-bold text-black dark:text-white">Student ID:</label>
                                <span x-text="studentDetails.student_id" class="ml-2"></span>
                            </div>

                            <div class="form-group">
                                <label class="font-bold text-black dark:text-white">Full Name:</label>
                                <span x-text="studentDetails.fullname" class="ml-2"></span>
                            </div>

                            <div class="form-group mb-4">
                                <label class="font-bold text-black dark:text-white">Status:</label>
                                <select x-model="studentDetails.status" name="status"
                                        class="form-control bg-gray-100 dark:bg-gray-800 rounded-lg shadow text-black dark:text-white">
                                    <option value="Active">Active</option>
                                    <option value="Inactive">Inactive</option>
                                    <option value="Drop Out">Drop Out</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="font-bold text-black dark:text-white">Preliminaries:</label>
                                <input x-model="studentDetails.preliminaries"
                                       name="preliminaries"
                                       class="form-control bg-gray-100 dark:bg-gray-800 rounded-lg shadow text-black dark:text-white"
                                       x-on:input="calculateFinalGrade()"
                                       :disabled="studentDetails.status === 'Drop Out'" />
                            </div>

                            <div class="form-group">
                                <label class="font-bold text-black dark:text-white">Midterms:</label>
                                <input x-model="studentDetails.midterms"
                                       name="midterms"
                                       class="form-control bg-gray-100 dark:bg-gray-800 rounded-lg shadow text-black dark:text-white"
                                       x-on:input="calculateFinalGrade()"
                                       :disabled="studentDetails.status === 'Drop Out'" />
                            </div>

                            <div class="form-group">
                                <label class="font-bold text-black dark:text-white">Finals:</label>
                                <input x-model="studentDetails.finals"
                                       name="finals"
                                       class="form-control bg-gray-100 dark:bg-gray-800 rounded-lg shadow text-black dark:text-white"
                                       x-on:input="calculateFinalGrade()"
                                       :disabled="studentDetails.status === 'Drop Out'" />
                            </div>

                            <div class="form-group">
                                <label class="font-bold text-black dark:text-white">Final Grade:</label>
                                <span x-text="studentDetails.final_grade" class="ml-2 font-semibold bg-gray-100 dark:bg-gray-800 rounded-lg shadow text-black dark:text-white"></span>
                                <input type="hidden" name="final_grade" x-model="studentDetails.final_grade" />
                            </div>

                            <input type="hidden" name="schedule_id" x-model="studentDetails.schedule_id" />

                            <div x-show="studentDetails.status === 'Drop Out'" class="text-red-600 font-semibold mt-2">
                                Editing of grades is disabled because the student has dropped out.
                            </div>

                            <div class="flex justify-end space-x-3 mt-6">
                                <button type="button"
                                        @click="closeEditModal()"
                                        class="px-4 py-2 bg-gray-400 text-white rounded hover:bg-gray-500">
                                    Cancel
                                </button>
                                <button type="submit"
                                        class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                    Update
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </template>
        @endif

    </div>

    <script>
        function getSwalTheme() {
            return document.documentElement.classList.contains('dark')
                ? { background: '#1f2937', color: '#f9fafb', confirmButtonColor: '#16a34a', cancelButtonColor: '#6b7280' }
                : { background: '#ffffff', color: '#111827', confirmButtonColor: '#16a34a', cancelButtonColor: '#6b7280' };
        }

        function showSwal(options) {
            Swal.fire({
                ...getSwalTheme(),
                ...options
            });
        }

        document.addEventListener('alpine:init', () => {
            Alpine.data('studentData', () => ({
                showEditModal: false,
                openRows: {},
                editingStudent: null,
                studentDetails: {
                    original_id: '',
                    student_id: '',
                    fullname: '',
                    status: 'Active',
                    preliminaries: '',
                    midterms: '',
                    finals: '',
                    final_grade: '',
                    schedule_id: ''
                },
                toggleRow(key) {
                    this.openRows[key] = !this.openRows[key];
                },
                isRowOpen(key) {
                    return !!this.openRows[key];
                },
                openEditModal(payload) {
                    this.editingStudent = payload.student_id;
                    this.studentDetails = {
                        original_id: payload.original_id || payload.student_id,
                        student_id: payload.student_id,
                        fullname: payload.fullname,
                        status: payload.status || 'Active',
                        preliminaries: payload.preliminaries || '',
                        midterms: payload.midterms || '',
                        finals: payload.finals || '',
                        final_grade: payload.final_grade || '',
                        schedule_id: payload.schedule_id || ''
                    };
                    this.showEditModal = true;
                    document.body.classList.add('modal-open');
                },
                closeEditModal() {
                    this.showEditModal = false;
                    this.editingStudent = null;
                    document.body.classList.remove('modal-open');
                },
                calculateFinalGrade() {
                    const p = parseFloat(this.studentDetails.preliminaries) || 0;
                    const m = parseFloat(this.studentDetails.midterms) || 0;
                    const f = parseFloat(this.studentDetails.finals) || 0;
                    const sum = (p * 0.30) + (m * 0.30) + (f * 0.40);
                    this.studentDetails.final_grade = sum.toFixed(2);
                }
            }));
        });

        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('updateForm');
            if (form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    Swal.fire({
                        ...getSwalTheme(),
                        title: 'Are you sure?',
                        text: "Do you want to update this student's information?",
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Yes, update it!',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            }
        });
    </script>
</x-admin-layout>
