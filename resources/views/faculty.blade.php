<x-admin-layout>
    @php
        // Ensure a $user variable is available for this view and any nested components
        $user = auth()->user();
    @endphp
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black leading-tight">
            {{ __('Faculty') }}
        </h2>
    </x-slot><br>
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' rel='stylesheet' />
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .container {
            max-width: 98%;
            max-height: 1000px;
            margin: 0 auto;
            background-color: white;
            border-radius: 2px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 10px;
        }

        .search-input {
            width: 100%;
            max-width: 390px;
            padding: 8px;
            border-color: rgba(7, 2, 2, 0.57);
            border-radius: 4px;
        }

        .search-input:focus {
            outline: none;
            border-color: rgba(7, 2, 2, 0.38);
        }

        .table-container {
            max-height: 1000px;
            margin-bottom: 5px;
            border-radius: 5px;
        }

        table {
            width: 100%;
            height: 90%;
            border: 1px solid #ddd;
            border-collapse: collapse;
        }

        thead {
            position: sticky;
            top: 0;
        }

        th,
        td {
            padding: 1px;
            text-align: center;
            border: 1px solid #ddd;
        }

        th {
            font-weight: bold;
        }

        .form-group {
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }

        .form-group label {
            width: 120px;
            font-size: 16px;
            color: #555;
        }

        .form-control {
            width: 500px;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            color: #333;
        }

        .form-control1 {
            width: 550px;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            color: #333;
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        .form-control::placeholder {
            color: #aaa;
            font-style: italic;
        }

        .box {
            width: 10%;
        }

        .box1 {
            width: 18%;
        }
    </style>
    <div class="container bg-white dark:bg-gray-800 rounded-lg shadow" x-data="{ 
    showEditModal: false, 
    showCreateModalUser: false, 
    showInfoModal: false,
    showDeleteModal: false, 
    editingUser: null,
    showConfirmationModal: false,
    formToSubmit: null,
     teacherDetails: { employeeID: '', name: '', email: '', status: '' , contact: '' , position: '' ,department: '' , image: ''} // Initialize teacherDetails
    }">
        <div x-data="{ showCreateModal: @json($errors->any()) }" class="bg-white dark:bg-gray-800">
            <button @click="showCreateModalUser = true"
                class="bg-blue-600 text-white px-5 py-3 mt-2 rounded hover:bg-blue-700 float-right m-3">Add Faculty
                Member</button>
            <h2 class="text-xl font-bold mb-6 text-black dark:text-white">Faculty Member List </h2><br>
            <div class="mb-4">

                @if(Session::has('success'))
                    <script>
                        document.addEventListener("DOMContentLoaded", function () {
                            const isDark = document.documentElement.classList.contains('dark');

                            Swal.fire({
                                title: 'Success!',
                                text: '{{ Session::get('success') }}',
                                icon: 'success',
                                confirmButtonText: 'OK',
                                timer: 3000,
                                timerProgressBar: true,
                                background: isDark ? '#1f2937' : '#ffffff',
                                color: isDark ? '#e5e7eb' : '#111827',
                                customClass: {
                                    confirmButton: 'bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded'
                                }
                            });
                        });
                    </script>
                @endif

                @if(Session::has('error'))
                    <script>
                        document.addEventListener("DOMContentLoaded", function () {
                            const isDark = document.documentElement.classList.contains('dark');

                            Swal.fire({
                                title: 'Error!',
                                text: '{{ Session::get('error') }}',
                                icon: 'error',
                                confirmButtonText: 'OK',
                                timer: 4000,
                                timerProgressBar: true,
                                background: isDark ? '#1f2937' : '#ffffff',
                                color: isDark ? '#e5e7eb' : '#111827',
                                customClass: {
                                    confirmButton: 'bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded'
                                }
                            });
                        });
                    </script>
                @endif


                <div class="table-container">
                    <form method="GET" class="mb-4 flex flex-wrap gap-4 items-center" x-data="{department: '{{ request('filter_department') }}',
                    selectedSpecialization: '{{ request('filter_specialization') }}',
                    specializations: {
                        'BSIT Information Management': ['Systems Analyst', 'Database Administrator', 'Systems Administrator', 'Web Developer/Programmer', 'IT Auditor', 'IT Consultant', 'Information Security Analyst', 'Network Engineer', 'Project Manager'],
                        'BSIT Information Security': ['Cybersecurity', 'Network Security', 'Information Security Risk Management', 'Computer Forensics', 'Ethical Hacking'],
                        'BSIT Network Administrator': ['Network Administrator', 'Network Engineer', 'Systems Administrator', 'IT Support Specialist', 'Security Analyst']
                    },
                    get filteredSpecializations() {
                        return this.department && this.specializations[this.department]
                            ? this.specializations[this.department]: [];
                    }
                }">

                        <input type="text" name="search" placeholder="Search..." value="{{ request('search') }}"
                            class="border p-2 rounded box1 bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white" />

                        <select name="filter_department"
                            class="border p-2 rounded box1 bg-white dark:bg-gray-800 rounded-lg shadow"
                            x-model="department">
                            <option value="" disabled selected>Major</option>
                            <option value="BSIT Information Management">BSIT Information Management</option>
                            <option value="BSIT Information Security">BSIT Information Security</option>
                            <option value="BSIT Network Administrator">BSIT Network Administrator</option>
                        </select>

                        <select name="filter_specialization"
                            class="border p-2 rounded bg-white dark:bg-gray-800 rounded-lg shadow" x-show="department">
                            <option value="" disabled selected>Specialization</option>
                            <template x-for="spec in filteredSpecializations" :key="spec">
                                <option :value="spec" x-text="spec" :selected="spec === selectedSpecialization">
                                </option>
                            </template>
                        </select>

                        <select name="filter_status"
                            class="border p-2 rounded box bg-white dark:bg-gray-800 rounded-lg shadow">
                            <option value="" disabled selected>Status</option>
                            <option value="Active" {{ request('filter_status') == 'Active' ? 'selected' : '' }}>Active
                            </option>
                            <option value="PartTime" {{ request('filter_status') == 'PartTime' ? 'selected' : '' }}>
                                PartTime</option>
                            <option value="Inactive" {{ request('filter_status') == 'Inactive' ? 'selected' : '' }}>
                                Inactive</option>
                            <option value="Resign" {{ request('filter_status') == 'Resign' ? 'selected' : '' }}>Resign
                            </option>
                        </select>

                        <select name="filter_gender"
                            class="border p-2 rounded box1 bg-white dark:bg-gray-800 rounded-lg shadow">
                            <option value="" disabled selected>Gender</option>
                            <option value="Male" {{ request('filter_gender') == 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ request('filter_gender') == 'Female' ? 'selected' : '' }}>Female
                            </option>
                        </select>

                        <button type="submit"
                            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">Filter</button>

                        @if(request('search') || request('filter_department') || request('filter_status') || request('filter_gender') || request('filter_specialization'))
                            <a href="{{ route('faculty') }}"
                                class="px-5 py-2 mr-2 bg-gray-400 text-white rounded hover:bg-gray-600 w-full sm:w-auto">Reset</a>
                        @endif
                    </form>
                    <table id="instructorTable">
                        <thead class="bg-white dark:bg-gray-800">
                            <tr>
                                <th>Emplyee ID</th>
                                <th>Role</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Gender</th>
                                <th>Major</th>
                                <th>Specialization</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($Teacher as $user)
                                <tr>
                                    <td>{{$user->employeeID}}</td>
                                    <td class="
                                                @if($user->role === 'Admin') text-red-600 font-bold
                                                @elseif($user->role === 'Supervisor') text-blue-500 font-bold
                                                @elseif($user->role === 'Secretary') text-yellow-500 font-bold
                                                @elseif($user->role === 'Faculty') text-green-600 font-bold
                                                @endif
                                            ">
                                        {{$user->role}}
                                    </td>
                                    <td>{{$user->name}}</td>
                                    <td>{{$user->email}}</td>
                                    <td>{{$user->gender}}</td>
                                    <td>{{$user->department}}</td>
                                    <td>{{$user->specialization}}</td>
                                    <td class="
                                                    @if($user->status === 'New') text-green-600 font-bold
                                                    @elseif($user->status === 'Active') text-green-500 font-bold
                                                    @elseif($user->status === 'Part Time') text-blue-600 font-bold
                                                    @elseif($user->status === 'Inactive') text-yellow-600 font-bold
                                                    @elseif($user->status === 'Resign') text-red-600 font-bold
                                                    @endif 
                                                   ">
                                        {{ $user->status }}
                                    </td>
                                    <td>
                                        <div class="flex items-center justify-center mb-2 space-x-2 m-2">
                                            @if(strtolower($user->status) === 'resign')
                                                {{-- Single Manage button that directly links to resigned faculty page --}}
                                                <a href="{{ route('faculty.archived') }}"
                                                    class="bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700 transition-all duration-300 shadow-md hover:shadow-lg">
                                                    Manage
                                                </a>
                                            @else
                                                                                {{-- Original buttons for active users --}}
                                                                                <button @click="showInfoModal = true; teacherDetails = {{ json_encode([
                                                    'employeeID' => $user->employeeID,
                                                    'name' => $user->name,
                                                    'role' => $user->role,
                                                    'specialization' => $user->specialization,
                                                    'position' => $user->position,
                                                    'email' => $user->email,
                                                    'status' => $user->status,
                                                    'contact' => $user->contact,
                                                    'department' => $user->department,
                                                    'image' => $user->image ? asset('storage/' . $user->image) : asset('images/default-user.png')
                                                ]) }}"
                                                                                    class="bg-blue-600 text-white px-5 py-1 rounded hover:bg-blue-700 transition-opacity duration-300">
                                                                                    View
                                                                                </button>

                                                                                <button @click="editingUser = '{{ $user->id }}'; showEditModal = true"
                                                                                    class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700 transition-opacity duration-300">
                                                                                    Update
                                                                                </button>

                                                                                {{-- Only show Resign button for Faculty role --}}
                                                                                @if($user->role === 'Faculty')
                                                                                    <form id="archive-form-{{ $user->id }}"
                                                                                        action="{{ route('faculty.archive', $user->id) }}" method="POST"
                                                                                        onsubmit="event.preventDefault(); confirmResign('archive-form-{{ $user->id }}')">
                                                                                        @csrf
                                                                                        @method('PATCH')
                                                                                        <button type="submit"
                                                                                            class="bg-red-600 text-white px-5 py-1 rounded hover:bg-red-700 transition-opacity duration-300">
                                                                                            Resign
                                                                                        </button>
                                                                                    </form>
                                                                                @endif
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            @if($Teacher->isEmpty())
                                <tr>
                                    <td colspan="9" class="py-6 text-center text-gray-500">No data found.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    <div class="mt-4">
                        {{ $Teacher->links('vendor.pagination.tailwind') }}
                    </div>
                    <script>
                        window.departmentSpecializations = {
                            'BSIT Information Management': ['Systems Analyst', 'Database Administrator', 'Systems Administrator', 'Web Developer/Programmer', 'IT Auditor', 'IT Consultant', 'Information Security Analyst', 'Network Engineer', 'Project Manager'],
                            'BSIT Information Security': ['Cybersecurity', 'Network Security', 'Information Security Risk Management', 'Computer Forensics', 'Ethical Hacking'],
                            'BSIT Network Administrator': ['Network Administrator', 'Network Engineer', 'Systems Administrator', 'IT Support Specialist', 'Security Analyst']
                        };
                    </script>

                    <!-- Create Faculty Account -->
                    <div x-show="showCreateModalUser" x-transition.opacity.duration.300ms
                        class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm flex items-center justify-center z-50"
                        @click.away="showCreateModalUser = false" x-data="{
                    department: '', // Start empty, will be set by Super Admin
                    specs: [],
                    specializations: {
                        'BSIT Information Management': ['Systems Analyst', 'Database Administrator', 'Systems Administrator', 'Web Developer/Programmer', 'IT Auditor', 'IT Consultant', 'Information Security Analyst', 'Network Engineer', 'Project Manager'],
                        'BSIT Information Security': ['Cybersecurity', 'Network Security', 'Information Security Risk Management', 'Computer Forensics', 'Ethical Hacking'],
                        'BSIT Network Administrator': ['Network Administrator', 'Network Engineer', 'Systems Administrator', 'IT Support Specialist', 'Security Analyst']
                    },
                    init() {
                        this.updateSpecs();
                    },
                    updateSpecs() {
                        this.specs = this.specializations[this.department] || [];
                    }
                }" x-init="init()">

                        <div x-show="showCreateModalUser" x-transition.scale.duration.300ms
                            class=" p-6 w-[75%] max-w-7xl mx-auto bg-white dark:bg-gray-800 rounded-lg shadow">
                            <h2 class="text-xl font-bold mb-6 text-center text-black dark:text-white"> Create Faculty
                                Account </h2>
                            <form method="POST" action="{{ route('faculty.store') }}"
                                @submit="showCreateModalUser = false">
                                @csrf
                                <div x-data="{ selectedRole: 'Faculty' }">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                        <div>

                                            @if(auth()->user()->role === 'Super Admin')
                                                <div class="form-group">
                                                    <x-input-label for="role" class="text-black dark:text-white"
                                                        :value="__('Role')" />
                                                    <select id="role"
                                                        class="block mt-1 w-full form-control bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white"
                                                        name="role" x-model="selectedRole" required>
                                                        <option value="Admin">Admin</option>
                                                        <option value="Secretary">Secretary</option>
                                                        <option value="Faculty">Faculty</option>
                                                    </select>
                                                </div>
                                            @endif
                                            @if(auth()->user()->role === 'Admin')
                                                <div class="form-group">
                                                    <x-input-label for="role" class="text-black dark:text-white"
                                                        :value="__('Role')" />
                                                    <select id="role"
                                                        class="block mt-1 w-full form-control bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white"
                                                        name="role" x-model="selectedRole" required>
                                                        <option value="Secretary">Secretary</option>
                                                        <option value="Faculty">Faculty</option>
                                                    </select>
                                                </div>
                                            @endif
                                            @if(in_array(auth()->user()->role, ['Supervisor', 'Secretary']))
                                                <div class="form-group">
                                                    <x-input-label for="role" class="text-black dark:text-white"
                                                        :value="__('Role')" />
                                                    <select id="role"
                                                        class="block mt-1 w-full form-control bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white"
                                                        name="role" x-model="selectedRole" required>
                                                        <option value="Faculty">Faculty</option>
                                                    </select>
                                                </div>
                                            @endif

                                            <!-- EmployeeID is auto-generated for Faculty -->
                                            <div class="mb-5" x-show="selectedRole === 'Faculty'">
                                                <label for="employeeID"
                                                    class="text-black dark:text-white ml-10">Employee ID is
                                                    Auto-generated</label>
                                            </div>

                                            <!-- Name -->
                                            <div class="form-group">
                                                <x-input-label for="name" class="font-bold text-black dark:text-white"
                                                    :value="__('Full Name')" />
                                                <x-text-input id="name"
                                                    class="block mt-1 w-full form-control bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white"
                                                    type="text" name="name" :value="old('name')" required autofocus
                                                    autocomplete="name" />
                                                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                            </div>

                                            <!-- Email -->
                                            <div class="form-group">
                                                <x-input-label for="email" class="font-bold text-black dark:text-white"
                                                    :value="__('Email')" />
                                                <x-text-input id="email"
                                                    class="block mt-1 w-full form-control bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white"
                                                    type="email" name="email" :value="old('email')" required
                                                    autocomplete="username" />
                                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                            </div>

                                            <!-- Contact -->
                                            <div class="form-group">
                                                <x-input-label for="contact" class="text-black dark:text-white"
                                                    :value="__('Contact')" />
                                                <x-text-input id="contact"
                                                    class="block mt-1 w-full form-control bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white"
                                                    type="text" name="contact" :value="old('contact')" required
                                                    autofocus autocomplete="contact" />
                                                <x-input-error :messages="$errors->get('contact')" class="mt-2" />
                                            </div>

                                            <!-- Gender -->
                                            <div class="form-group">
                                                <x-input-label for="gender" class="text-black dark:text-white"
                                                    :value="__('Gender')" />
                                                <div class="flex items-center">
                                                    <label class="mr-4 text-black dark:text-white">
                                                        <input type="radio" name="gender" value="Male" required>
                                                        Male
                                                    </label>
                                                    <label class="mr-4 text-black dark:text-white">
                                                        <input type="radio" name="gender" value="Female" required>
                                                        Female
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            <!-- Department (Faculty only) -->
                                            <div class="form-group" x-show="selectedRole === 'Faculty'">
                                                <x-input-label for="department" class="text-black dark:text-white"
                                                    :value="__('Department')" />
                                                <select id="department" name="department"
                                                    class="block mt-1 w-full form-control1 bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white"
                                                    x-bind:required="selectedRole === 'Faculty'" x-model="department"
                                                    @change="updateSpecs" x-init="updateSpecs">
                                                    <option value="">Select Major</option>
                                                    <option value="BSIT Information Management">Bachelor of Science in
                                                        Information Technology - Information Management</option>
                                                    <option value="BSIT Information Security">Bachelor of Science in
                                                        Information Technology - Information Security</option>
                                                    <option value="BSIT Network Administrator">Bachelor of Science in
                                                        Information Technology - Network Administrator</option>
                                                </select>
                                            </div>

                                            <!-- Specialization (Faculty only) -->
                                            <div class="form-group mb-2" x-show="selectedRole === 'Faculty'">
                                                <x-input-label for="specialization" class="text-black dark:text-white"
                                                    :value="__('Specialization')" />
                                                <select id="specialization" name="specialization"
                                                    class="block w-full form-control1 bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white"
                                                    x-bind:required="selectedRole === 'Faculty'">
                                                    <option value="" disabled selected>Select Specialization</option>
                                                    <template x-for="spec in specs" :key="spec">
                                                        <option :value="spec" x-text="spec"></option>
                                                    </template>
                                                </select>
                                            </div>

                                            <!-- Position -->
                                            <div class="form-group">
                                                <x-input-label for="position"
                                                    class="font-bold text-black dark:text-white"
                                                    :value="__('Position')" />
                                                <select
                                                    class="block mt-1 w-full form-control1 bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white"
                                                    id="position" name="position" required>
                                                    <option value="" disabled selected>Select Position</option>
                                                    <option value="Instructor">Instructor</option>
                                                    <option value="Assistant Professor">Assistant Professor</option>
                                                    <option value="Associate Professor">Associate Professor</option>
                                                    <option value="Professor">Professor</option>
                                                </select>
                                            </div>

                                            <!-- Status -->
                                            <div class="form-group">
                                                <x-input-label for="status" class="font-bold text-black dark:text-white"
                                                    :value="__('Status')" />
                                                <select id="status" name="status"
                                                    class="block mt-1 w-full form-control1 bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white"
                                                    required>
                                                    <option value="" disabled selected>Select Status</option>
                                                    <option value="New">Newly Hired</option>
                                                    <option value="Part Time">Part Time</option>
                                                </select>
                                            </div>

                                            <!-- Password -->
                                            <div class="form-group">
                                                <x-input-label for="password"
                                                    class="font-bold text-black dark:text-white"
                                                    :value="__('Password')" />
                                                <x-text-input id="password"
                                                    class="block mt-1 w-full form-control1 bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white"
                                                    type="password" name="password" required
                                                    autocomplete="new-password" />
                                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                            </div>

                                            <!-- Confirm Password -->
                                            <div class="form-group">
                                                <x-input-label for="password_confirmation"
                                                    class="font-bold text-black dark:text-white" :value="__('Confirm Password')" />
                                                <x-text-input id="password_confirmation"
                                                    class="block mt-1 w-full form-control1 bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white"
                                                    type="password" name="password_confirmation" required
                                                    autocomplete="new-password" />
                                                <x-input-error :messages="$errors->get('password_confirmation')"
                                                    class="mt-2" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-end mt-4">
                                        <button @click="showCreateModalUser = false" type="button"
                                            class="px-5 py-2 mr-2 bg-gray-400 text-white rounded hover:bg-gray-600 w-full sm:w-auto">Cancel</button>
                                        <button type="submit"
                                            class="bg-blue-600 text-white px-7 py-2 rounded hover:bg-blue-700 transition">
                                            Create Account</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Update Faculty Account -->
                    <div x-show="showEditModal" x-transition.opacity.duration.300ms
                        class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm flex items-center justify-center z-50"
                        @click.self="showEditModal = false">
                        <div x-show="showEditModal" x-transition.scale.duration.300ms
                            class=" p-6 rounded-lg shadow-lg w-[75%] max-w-7xl mx-auto bg-white dark:bg-gray-800 rounded-lg shadow">
                            <h2 class="text-xl font-bold mb-6 text-center text-black dark:text-white">Update Instructor
                            </h2>
                            @foreach($Teacher as $user)
                                <form x-show="editingUser == {{ $user->id }}" action="{{ route('faculty.update', $user) }}"
                                    method="POST"
                                    @submit.prevent="formToSubmit = $event.target; showConfirmationModal = true" x-data="{
                                            selectedRole: '{{ $user->role }}',
                                            department: '{{ $user->department }}',
                                            selectedSpecialization: '{{ $user->specialization }}',
                                            specs: [],
                                            specializations: {
                                                'BSIT Information Management': ['Systems Analyst', 'Database Administrator', 'Systems Administrator', 'Web Developer/Programmer', 'IT Auditor', 'IT Consultant', 'Information Security Analyst', 'Network Engineer', 'Project Manager'],
                                                'BSIT Information Security': ['Cybersecurity', 'Network Security', 'Information Security Risk Management', 'Computer Forensics', 'Ethical Hacking'],
                                                'BSIT Network Administrator': ['Network Administrator', 'Network Engineer', 'Systems Administrator', 'IT Support Specialist', 'Security Analyst']
                                            },
                                            updateSpecs() {
                                                this.specs = this.specializations[this.department] || [];
                                                if (!this.specs.includes(this.selectedSpecialization)) {
                                                    this.selectedSpecialization = '';
                                                }
                                            }
                                        }" x-init="updateSpecs()">
                                    @csrf
                                    @method('PUT')

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                        <div>
                                            <!-- Employee ID (Faculty only) -->
                                            <div class="form-group mb-2" x-show="selectedRole === 'Faculty'">
                                                <label class="font-bold text-black dark:text-white">Employee ID</label>
                                                {{ $user->employeeID }}
                                            </div>

                                            <!-- Full Name -->
                                            <div class="form-group mb-2">
                                                <label class="font-bold text-black dark:text-white">Full Name</label>
                                                {{ $user->name }}
                                            </div>

                                            <!-- Email -->
                                            <div class="form-group mb-2">
                                                <label class="font-bold text-black dark:text-white">Email</label>
                                                {{ $user->email }}
                                            </div>

                                            <!-- Role -->
                                            @if(auth()->user()->role === 'Super Admin')
                                                <div class="form-group">
                                                    <x-input-label for="role" class="text-black dark:text-white"
                                                        :value="__('Role')" />
                                                    <select id="role"
                                                        class="block mt-1 w-full form-control bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white"
                                                        name="role" x-model="selectedRole" required>
                                                        <option value="Admin">Admin</option>
                                                        <option value="Supervisor">Supervisor</option>
                                                        <option value="Secretary">Secretary</option>
                                                        <option value="Faculty">Faculty</option>
                                                    </select>
                                                </div>
                                            @endif
                                            @if(auth()->user()->role === 'Admin')
                                                <div class="form-group">
                                                    <x-input-label for="role" class="text-black dark:text-white"
                                                        :value="__('Role')" />
                                                    <select id="role"
                                                        class="block mt-1 w-full form-control bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white"
                                                        name="role" x-model="selectedRole" required>
                                                        <option value="Supervisor">Supervisor</option>
                                                        <option value="Secretary">Secretary</option>
                                                        <option value="Faculty">Faculty</option>
                                                    </select>
                                                </div>
                                            @endif
                                            @if(in_array(auth()->user()->role, ['Supervisor', 'Secretary']))
                                                <div class="form-group">
                                                    <x-input-label for="role" class="text-black dark:text-white"
                                                        :value="__('Role')" />
                                                    <select id="role"
                                                        class="block mt-1 w-full form-control bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white"
                                                        name="role" x-model="selectedRole" required>
                                                        <option value="Faculty">Faculty</option>
                                                    </select>
                                                </div>
                                            @endif
                                        </div>

                                        <div>
                                            <!-- Department (Faculty only) -->
                                            <div class="form-group mb-2" x-show="selectedRole === 'Faculty'">
                                                <label class="font-bold text-black dark:text-white">Major</label>
                                                <select
                                                    class="form-control bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white"
                                                    name="department" x-model="department" @change="updateSpecs"
                                                    x-bind:required="selectedRole === 'Faculty'">
                                                    <option value="{{ $user->department }}" disabled selected>
                                                        {{ $user->department }}
                                                    </option>
                                                    <option value="BSIT Information Management">BSIT Information Management
                                                    </option>
                                                    <option value="BSIT Information Security">BSIT Information Security
                                                    </option>
                                                    <option value="BSIT Network Administrator">BSIT Network Administrator
                                                    </option>
                                                </select>
                                            </div>

                                            <!-- Specialization (Faculty only) -->
                                            <div class="form-group mb-2" x-show="selectedRole === 'Faculty'">
                                                <label class="font-bold text-black dark:text-white">Specialization</label>
                                                <select
                                                    class="form-control bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white"
                                                    name="specialization" x-model="selectedSpecialization"
                                                    x-bind:required="selectedRole === 'Faculty'">
                                                    <option value="{{ $user->specialization }}" disabled selected>
                                                        {{ $user->specialization }}
                                                    </option>
                                                    <template x-for="spec in specs" :key="spec">
                                                        <option :value="spec" x-text="spec"></option>
                                                    </template>
                                                </select>
                                            </div>

                                            <!-- Position -->
                                            <div class="form-group mb-2">
                                                <label class="font-bold text-black dark:text-white">Position</label>
                                                <select
                                                    class="form-control bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white"
                                                    name="position" required>
                                                    <option value="{{ $user->position }}" disabled selected>
                                                        {{ $user->position }}
                                                    </option>
                                                    <option value="Instructor" {{ $user->position == 'Instructor' ? 'selected' : '' }}>Instructor</option>
                                                    <option value="Assistant Professor" {{ $user->position == 'Assistant Professor' ? 'selected' : '' }}>Assistant Professor</option>
                                                    <option value="Associate Professor" {{ $user->position == 'Associate Professor' ? 'selected' : '' }}>Associate Professor</option>
                                                    <option value="Professor" {{ $user->position == 'Professor' ? 'selected' : '' }}>Professor</option>
                                                </select>
                                            </div>

                                            <!-- Status -->
                                            <div class="form-group mb-2">
                                                <label class="font-bold text-black dark:text-white">Status</label>
                                                <select
                                                    class="form-control bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white"
                                                    name="status" required>
                                                    <option value="{{ $user->status }}" disabled selected>
                                                        {{ $user->status }}
                                                    </option>
                                                    <option value="Active" {{ $user->status == 'Active' ? 'selected' : '' }}>
                                                        Active</option>
                                                    <option value="Inactive" {{ $user->status == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex justify-end space-x-2">
                                        <button type="button" @click="showEditModal = false"
                                            class="bg-gray-400 text-white px-5 py-2 rounded hover:bg-gray-600">Cancel</button>
                                        <button type="submit"
                                            class="bg-green-600 text-white px-5 py-2 rounded hover:bg-green-700">Update</button>
                                    </div>
                                </form>
                            @endforeach
                        </div>
                    </div>

                    <div x-show="showConfirmationModal" x-transition
                        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
                        @click.self="showConfirmationModal = false">
                        <div
                            class="p-6 w-80 text-center bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white">
                            <h3 class="text-lg font-bold mb-4 text-black dark:text-white">Confirm Update</h3>
                            <p class="mb-6 text-black dark:text-white">Are you sure you want to update this account?</p>
                            <div class="flex flex-col sm:flex-row justify-center gap-3">
                                <button @click="showConfirmationModal = false"
                                    class="px-5 py-2 mr-2 bg-gray-400 text-white rounded hover:bg-gray-600 w-full sm:w-auto">Cancel</button>
                                <button @click="formToSubmit.submit()"
                                    class="px-5 py-2 bg-green-600 text-white rounded hover:bg-green-700 w-full sm:w-auto">Yes,
                                    Update</button>
                            </div>
                        </div>
                    </div>

                    <!-- Test View Button and Modal -->
                    <div class="relative">
                        <div x-show="showInfoModal" x-transition.opacity.duration.300ms
                            class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm flex items-center justify-center z-50 p-4"
                            @click.away="showInfoModal = false">

                            <!-- ID Card Container -->
                            <div x-show="showInfoModal" x-transition.scale.duration.300ms
                                class="relative w-full max-w-md">

                                <!-- Close Button -->
                                <button @click="showInfoModal = false"
                                    class="absolute -top-4 -right-4 z-10 bg-white dark:bg-gray-700 rounded-full p-2 shadow-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="h-6 w-6 text-gray-700 dark:text-gray-200" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>

                                <!-- ID Card -->
                                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl overflow-hidden">

                                    <!-- Header with Company Branding -->
                                    <div
                                        class="relative h-48 bg-gradient-to-br from-blue-600 via-blue-700 to-blue-800 overflow-hidden">
                                        <!-- Decorative Elements -->
                                        <div
                                            class="absolute top-0 right-0 w-64 h-64 bg-blue-500 opacity-20 rounded-full -mr-32 -mt-32">
                                        </div>
                                        <div
                                            class="absolute bottom-0 right-0 w-96 h-32 bg-gradient-to-tl from-cyan-400 to-transparent opacity-30 transform rotate-12">
                                        </div>

                                        <!-- Company Logo and Name -->
                                        <div class="relative pt-6 px-6 flex items-center space-x-3">
                                            <div
                                                class="w-12 h-12 bg-transparent rounded-full flex items-center justify-center overflow-hidden">
                                                <img src="{{ asset('logo/bcp.png') }}" alt="Application Logo"
                                                    class="w-full h-full object-cover" />
                                            </div>
                                            <div class="text-white">
                                                <h3 class="text-lg font-bold"
                                                    x-text="'BSIT ' + (teacherDetails.role || '')"></h3>
                                                <h2 class="text-xs opacity-90">Bestlink College of the Philippines</h2>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Photo Circle Overlay -->
                                    <div class="flex justify-center -mt-20 mb-4">
                                        <div class="relative">
                                            <div
                                                class="w-36 h-36 rounded-full border-4 border-blue-600 overflow-hidden shadow-xl bg-white">
                                                <img :src="teacherDetails.image" alt="User Photo"
                                                    class="w-full h-full object-cover">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- User Information -->
                                    <div class="px-8 pb-8">
                                        <!-- Name and Position -->
                                        <div class="text-center mb-6">
                                            <h2 class="text-2xl font-bold text-gray-900 dark:text-white uppercase tracking-wide"
                                                x-text="teacherDetails.name"></h2>
                                            <p class="text-sm text-gray-600 dark:text-gray-400 uppercase tracking-wider mt-1"
                                                x-text="teacherDetails.department"></p>
                                            <p class="text-sm text-gray-600 dark:text-gray-400 uppercase tracking-wider mt-1"
                                                x-text="teacherDetails.specialization"></p>
                                        </div>

                                        <!-- Divider -->
                                        <div class="border-t border-gray-200 dark:border-gray-700 mb-6"></div>

                                        <!-- Details -->
                                        <div class="space-y-4">
                                            <div class="flex items-center justify-between py-2">
                                                <span class="text-sm font-semibold text-gray-600 dark:text-gray-400">ID
                                                    No</span>
                                                <span class="text-sm font-mono text-gray-900 dark:text-white"
                                                    x-text="teacherDetails.employeeID"></span>
                                            </div>

                                             <div class="flex items-center justify-between py-2">
                                                <span
                                                    class="text-sm font-semibold text-gray-600 dark:text-gray-400">Position</span>
                                                <span
                                                    class="text-sm text-gray-900 dark:text-white break-all text-right ml-4"
                                                    x-text="teacherDetails.position"></span>
                                            </div>

                                            <div class="flex items-center justify-between py-2">
                                                <span
                                                    class="text-sm font-semibold text-gray-600 dark:text-gray-400">E-mail</span>
                                                <span
                                                    class="text-sm text-gray-900 dark:text-white break-all text-right ml-4"
                                                    x-text="teacherDetails.email"></span>
                                            </div>

                                            <div class="flex items-center justify-between py-2">
                                                <span
                                                    class="text-sm font-semibold text-gray-600 dark:text-gray-400">Phone</span>
                                                <span class="text-sm text-gray-900 dark:text-white"
                                                    x-text="teacherDetails.contact"></span>
                                            </div>

                                            <div class="flex items-center justify-between py-2"
                                                x-show="teacherDetails.status">
                                                <span
                                                    class="text-sm font-semibold text-gray-600 dark:text-gray-400">Status</span>
                                                <span
                                                    class="text-sm px-3 py-1 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded-full"
                                                    x-text="teacherDetails.status"></span>
                                            </div>
                                        </div>

                                        <!-- Action Button -->
                                        <div class="mt-8">
                                            <button
                                                class="w-full px-5 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg shadow-lg">
                                                <a href="{{ route('schedule') }}" class="block">Check Schedule</a>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>


        <script>
            function confirmResign(formId) {
                const isDarkMode = document.documentElement.classList.contains('dark');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "This faculty member will be marked as Resigned.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, Mark as Resigned',
                    cancelButtonText: 'Cancel',
                    background: isDarkMode ? '#1f2937' : '#ffffff',
                    color: isDarkMode ? '#e5e7eb' : '#111827',
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#6b7280'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById(formId).submit();
                    }
                });
            }
        </script>
</x-admin-layout>