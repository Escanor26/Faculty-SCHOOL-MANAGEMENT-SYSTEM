<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot><br>
    
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <style>
        .container {
            max-width: 98%;
            margin: 0 auto;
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
        th, td {
            padding: 5px;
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
            width: 700px;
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
        .box{
            width: 15%;
        }
    </style>

<div class="container bg-white dark:bg-gray-800 rounded-lg shadow"
    x-data="{
        showEditModal: false,
        showCreateModal: @json($errors->any()),
        showDeleteModal: false,
        editingSchedule: null,
        deletingSchedule: null,
        openRow: null,
        openUser: null,
        scheduleDetails: {
            User: '', Code: '', Subject: '', Section: '',
            Day: '', Start_time: '', End_time: '', Room: ''
        }
    }">

    @if(session('success'))
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                DarkSwal({
                    title: '✅ Success!',
                    text: "{{ session('success') }}",
                    icon: 'success',
                    confirmButtonText: 'OK',
                    timer: 3000,
                    timerProgressBar: true,
                    customClass: {
                        confirmButton: 'bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded'
                    }
                });
            });
        </script>
    @endif

    @if(session('error'))
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                DarkSwal({
                    title: '❌ Error!',
                    text: "{{ session('error') }}",
                    icon: 'error',
                    confirmButtonText: 'OK',
                    timer: 4000,
                    timerProgressBar: true,
                    customClass: {
                        confirmButton: 'bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded'
                    }
                });
            });
        </script>
    @endif

    @if(auth()->user()->role === 'Admin' || auth()->user()->role === 'Super Admin' || auth()->user()->role === 'Secretary' || auth()->user()->role === 'Supervisor')
            <button @click="showCreateModal = true"
                class="bg-blue-600 text-white px-8 py-2 mb-5 rounded hover:bg-blue-700 float-right m-3 transition-opacity duration-300">
                Create New Schedule
            </button>
    @endif
    <h2 class="text-xl font-bold mb-6 text-black dark:text-white">Schedules</h2>
    @if(auth()->user()->role === 'Admin' || auth()->user()->role === 'Super Admin'|| auth()->user()->role === 'Secretary' || auth()->user()->role === 'Supervisor')
        <!-- Time Table Schedule -->
        <div class="mt-10">
            <label for="userDropdown" class="font-bold text-black dark:text-white">Time Table:</label>
                <select id="userDropdown" x-model="openUser" class="border p-2 rounded mb-4 box bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white">
                    <option value="">Choose Instructor</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>

                @foreach($users as $user)
                    <div x-show="openUser == '{{ $user->id }}'" class="mt-6 border p-4 rounded bg-white bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white">
                        <h2 class="text-lg font-semibold mb-4">Weekly Schedule for {{ $user->name }}</h2>
                        <table class="table-auto w-full border-collapse">
                            <thead>
                                <tr class="bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white">
                                    <th class="border p-2"></th>
                                    @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'] as $day)
                                        <th class="border p-2">{{ $day }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $timeSlots = [
                                        '06:00 AM - 07:55 AM',
                                        '08:00 AM - 09:55 AM',
                                        '10:00 AM - 11:55 AM',

                                        '01:00 PM - 02:55 PM',
                                        '03:00 PM - 04:55 PM',
                                        '05:00 PM - 06:55 PM',
                                        '07:00 PM - 08:55 PM',  
                                    ];
                                @endphp

                                @foreach($timeSlots as $slot)
                                    <tr>
                                        <td class="border p-2">{{ $slot }}</td>
                                        @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'] as $day)
                                            <td class="border p-2">
                                                @php
                                                    $startEnd = explode(' - ', $slot);
                                                    $startTime = \Carbon\Carbon::createFromFormat('h:i A', $startEnd[0]);
                                                    $endTime = \Carbon\Carbon::createFromFormat('h:i A', $startEnd[1]);
                                                    $slotSchedules = $schedules->filter(fn($s) =>
                                                        $s->user_id == $user->id &&
                                                        $s->Day == $day &&
                                                        \Carbon\Carbon::createFromFormat('H:i:s', $s->Start_time)->between($startTime, $endTime)
                                                    );
                                                @endphp
                                                @foreach($slotSchedules as $sched)
                                                <div class="slot" style="background-color: yellow; color: black; padding: 1px; margin-bottom: 2px;">
                                                    <strong>Subject:</strong> {{ $sched->Subject }}<br>
                                                    <strong>Section:</strong> {{ $sched->Section }}<br>
                                                    <strong>Room:</strong> {{ $sched->Room }}
                                                </div>
                                                @endforeach
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endforeach
        </div>
    @endif

    @if(auth()->user()->role === 'Faculty')
            <!-- Time Table Schedule Faculty -->

        @php
            $user = auth()->user();
        @endphp

        <div class="mt-6 p-4 rounded bg-white dark:bg-gray-800 text-black dark:text-white">
            <button class="bg-blue-600 text-white px-7 py-2 mb-4 rounded hover:bg-blue-700 float-right transition-all duration-300">
                <a href="{{ route('schedule.pdf', ['user' => Auth::user()->id]) }}" target="_blank">
                    Print My Schedule
                </a>
            </button>
            <h2 class="text-lg font-semibold mb-4">Weekly Schedule for {{ $user->name }}</h2>
            <table class="table-auto w-full border-collapse">
                <thead>
                    <tr class="bg-white dark:bg-gray-800 text-black dark:text-white">
                        <th class="border p-2"></th>
                        @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'] as $day)
                            <th class="border p-2">{{ $day }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @php
                        $timeSlots = [
                            '06:00 AM - 07:55 AM',
                            '08:00 AM - 09:55 AM',
                            '10:00 AM - 11:55 AM',

                            '01:00 PM - 02:55 PM',
                            '03:00 PM - 04:55 PM',
                            '05:00 PM - 06:55 PM',
                            '07:00 PM - 08:55 PM', 
                        ];
                    @endphp

                    @foreach($timeSlots as $slot)
                        <tr>
                            <td class="border p-2">{{ $slot }}</td>
                            @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'] as $day)
                                <td class="border p-2">
                                    @php
                                        $startEnd = explode(' - ', $slot);
                                        $startTime = \Carbon\Carbon::createFromFormat('h:i A', $startEnd[0]);
                                        $endTime = \Carbon\Carbon::createFromFormat('h:i A', $startEnd[1]);
                                        $slotSchedules = $schedules->filter(fn($s) =>
                                            $s->user_id == $user->id &&
                                            $s->Day == $day &&
                                            \Carbon\Carbon::createFromFormat('H:i:s', $s->Start_time)->between($startTime, $endTime)
                                        );
                                    @endphp

                                    @foreach($slotSchedules as $sched)
                                        @php
                                            // Define day-specific background colors
                                            $dayColors = [
                                                'Monday' => '#FFD700',     
                                                'Tuesday' => '#ADD8E6',    // Light Blue
                                                'Wednesday' => '#90EE90',  // Light Green
                                                'Thursday' => '#FFB6C1',   // Light Pink
                                                'Friday' => '#FFA07A',     // Light Salmon
                                                'Saturday' => '#D8BFD8',   // Thistle
                                            ];
                                            // Get the color based on the day
                                            $backgroundColor = $dayColors[$sched->Day] ?? '#FFFF00'; // default to Yellow
                                        @endphp

                                        <div class="slot" style="background-color: {{ $backgroundColor }}; color: black; padding: 5px; margin-bottom: 4px; border-radius: 4px;">
                                            <strong>Subject:</strong> {{ $sched->Subject }}<br>
                                            <strong>Section:</strong> {{ $sched->Section }}<br>
                                            <strong>Room:</strong> {{ $sched->Room }}
                                        </div>
                                    @endforeach

                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
      
    @if(auth()->user()->role === 'Admin' || auth()->user()->role === 'Super Admin'|| auth()->user()->role === 'Secretary' || auth()->user()->role === 'Supervisor')
    <!-- Collapse Table -->
            <table class="table w-full mt-5 bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white">
                <thead>
                    <tr>
                        <th>Instructor</th>                        
                    </tr>
                </thead>
                <tbody>
                    @php
                        $groupedSchedules = $schedules->groupBy('user_id');
                    @endphp

                    @forelse ($groupedSchedules as $userId => $schedulesByUser)
                        @php $instructor = $schedulesByUser->first()->user; @endphp

                        <!-- Drop Down -->
                        <tr @click="openRow === {{ $instructor->id }} ? openRow = null : openRow = {{ $instructor->id }}"
                            class="cursor-pointer">
                            <td>{{ $instructor->name }}</td>                       
                        </tr>
                        <!-- Collapse Schedule -->
                        <tr x-show="openRow === {{ $instructor->id }}" x-transition class="bg-white bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white">
                            <td colspan="3">
                                <div class="p-4">
                                    <ul>
                                        @foreach ($schedulesByUser as $schedule)
                                            <table class="w-full text-sm text-left border border-gray-300 rounded mb-4">
                                                <thead>
                                                    <tr>
                                                        <th>Subject</th>
                                                        <th>Section</th>  
                                                        <th>Day</th> 
                                                        <th>Start - End</th>
                                                        <th>Room</th>   
                                                        <th></th>  
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td class="border px-3 py-2">{{ $schedule->Subject }}</td>
                                                        <td class="border px-3 py-2">{{ $schedule->Section }}</td>
                                                        <td class="border px-3 py-2">{{ $schedule->Day }}</td>
                                                        <td>{{ \Carbon\Carbon::createFromFormat('H:i:s', $schedule->Start_time)->format('h:i A') }} - 
                                                            {{ \Carbon\Carbon::createFromFormat('H:i:s', $schedule->End_time)->format('h:i A') }}</td>
                                                        <td class="border px-3 py-2">{{ $schedule->Room }}</td>
                                                        <td>
                                                            <div class="flex items-center justify-center mb-2">
                                                                <button @click="editingSchedule = {{ $schedule->id }}; showEditModal = true" class="bg-green-600 text-white px-6 py-2 mt-3 mr-3 rounded hover:bg-green-700 transition-opacity duration-300ms"><ion-icon name="create-sharp"></ion-icon></button>
                                                                <button 
                                                                    @click="deletingSchedule = {{ $schedule->id }}; showDeleteModal = true"
                                                                    class="bg-red-600 text-white px-6 py-2 mt-3 mr-3 rounded hover:bg-red-700 transition-opacity duration-300ms">
                                                                    <ion-icon name="trash-sharp"></ion-icon>
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        @endforeach
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center">No schedules found.</td></tr>
                    @endforelse
                </tbody>
            </table>
    @endif

    <!-- Delete Schedule Modal -->
    <div x-show="showDeleteModal" x-transition.opacity
        class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm flex items-center justify-center z-50"
        @click.away="showDeleteModal = false">
        <div x-show="showDeleteModal" x-transition.scale
            class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md mx-auto bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white">
            <h2 class="text-xl font-bold mb-4 text-red-600 text-center">Confirm Delete</h2>
            <p class="text-center mb-6 text-black dark:text-white">Are you sure you want to delete this schedule? This action cannot be undone.</p>
            <form :action="`/schedule/${deletingSchedule}`" method="POST">
                @csrf
                @method('DELETE')
                
                <div class="flex justify-center space-x-4">
                    <button type="button"
                            @click="showDeleteModal = false"
                            class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-600">
                        Cancel
                    </button>

                    <button type="submit"
                            class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                        Yes, Delete
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Create Schedule Modal -->
    <div x-show="showCreateModal" x-transition.opacity
        class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm flex items-center justify-center z-50"
        @click.away="showCreateModal = false">
        <div x-show="showCreateModal" x-transition.scale
            class="bg-white p-6 rounded-lg shadow-lg w-[90%] max-w-4xl mx-auto bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white">
            <h2 class="text-xl font-bold mb-6 text-center text-black dark:text-white">Create Schedule</h2>
            <form action="{{ route('schedule.store') }}" method="post">
                @csrf

                <div class="form-group">
                    <label class="text-black dark:text-white">Instructor</label>
                        <select name="user_id" class="form-control bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white" required>
                            <option value="" disabled selected>Select Instructor</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                </div>

                <div class="form-group">
                    <label class="text-black dark:text-white">Code</label>
                    <input type="text" class="form-control bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white" name="Code" required>
                </div>

                <div class="form-group">
                    <label class="text-black dark:text-white">Subject</label>
                    <input type="text" class="form-control bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white" name="Subject" required>
                </div>

                <div class="form-group">
                    <label class="text-black dark:text-white">Section</label>
                    <!--<input type="text" class="form-control bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white" name="Section" required> -->
                    <select name="Section" class="form-control bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white">
                        <option value="" disabled selected>Select Section</option>
                        @foreach($sections as $section)
                            <option value="{{ $section }}">{{ $section }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="text-black dark:text-white">Day</label>
                    <select name="Day" class="form-control bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white" required>
                        <option value="">Select Day</option>
                        @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'] as $day)
                            <option value="{{ $day }}">{{ $day }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="text-black dark:text-white">Start Time</label>
                    <select id="createStartTime" name="Start_time" class="form-control bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white" required onchange="setCreateEndTime()">
                        <option value="">Select Start Time</option>
                        <option value="06:00:00">06:00 AM</option>
                        <option value="08:00:00">08:00 AM</option>
                        <option value="10:00:00">10:00 AM</option>

                        <option value="13:00:00">01:00 PM</option>
                        <option value="15:00:00">03:00 PM</option>
                        <option value="17:00:00">05:00 PM</option>
                        <option value="19:00:00">07:00 PM</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="text-black dark:text-white">End Time</label>
                    <select id="createEndTime" name="End_time" class="form-control bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white" required>
                        <option value="">Select End Time</option>
                        <option value="07:55:00">07:55 AM</option>
                        <option value="09:55:00">09:55 AM</option>
                        <option value="11:55:00">11:55 AM</option>

                        <option value="14:55:00">02:55 PM</option>
                        <option value="16:55:00">04:55 PM</option>
                        <option value="18:55:00">06:55 PM</option>
                        <option value="20:55:00">08:55 PM</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="text-black dark:text-white">Room</label>
                    <input type="text" class="form-control bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white" name="Room" required>
                </div>
                
                <div class="flex justify-end mt-4">
                    <button type="button" @click="showCreateModal = false" class="px-5 py-2 mr-2 bg-gray-400 text-white rounded hover:bg-gray-600 w-full sm:w-auto">Cancel</button>
                    <button type="submit" class="bg-green-600 text-white px-7 py-2 rounded hover:bg-green-700 transition.opacity.duration.300ms">Create Schedule</button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Update Modal -->
    <div x-show="showEditModal" x-transition.opacity.duration.300ms 
        class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm flex items-center justify-center z-50"
        @click.self="showEditModal = false">
        <div x-show="showEditModal" x-transition.scale.duration.300ms 
            class="bg-white p-6 rounded-lg shadow-lg w-[90%] max-w-2xl mx-auto bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white">
            <h2 class="text-xl font-bold mb-6 text-center text-black dark:text-white">Update Schedule</h2>
            
            @foreach ($schedules as $schedule)
                <form x-show="editingSchedule == {{ $schedule->id }}" action="{{ route('schedule.update', $schedule->id) }}" method="post">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label class="text-black dark:text-white">Instructor</label>
                        <span>{{ $schedule->User->name }}</span>
                    </div>

                    <div class="form-group">
                        <input type="hidden" name="user_id" value="{{ $schedule->user_id }}">
                        <label class="text-black dark:text-white">Code</label>
                        <input type="text" class="form-control bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white" id="Code_{{ $schedule->id }}" name="Code" value="{{ $schedule->Code }}" required>
                    </div>

                    <div class="form-group">
                        <label class="text-black dark:text-white">Subject</label>
                        <input type="text" class="form-control bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white" id="Subject_{{ $schedule->id }}" name="Subject" value="{{ $schedule->Subject }}" required>
                    </div>

                    <div class="form-group">
                        <label class="text-black dark:text-white">Section</label>
                        <select name="Section" class="form-control bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white" required>
                            <option value="" disabled selected>Select Section</option>
                            @foreach($sections as $section)
                                <option value="{{ $section }}">{{ $section }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="text-black dark:text-white">Day</label>
                        <select name="Day" class="form-control bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white" required>
                            <option value="">Select Day</option>
                            @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'] as $Day)
                                <option value="{{ $Day }}" {{ $schedule->Day == $Day ? 'selected' : '' }}>{{ $Day }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="text-black dark:text-white">Start Time</label>
                        <select id="startTime_{{ $schedule->id }}" name="Start_time" class="form-control bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white" required onchange="setUpdateEndTime({{ $schedule->id }})">
                            <option value="">Select Start Time</option>
                            <option value="06:00:00" {{ $schedule->Start_time == '06:00:00' ? 'selected' : '' }}>06:00 AM</option>
                            <option value="08:00:00" {{ $schedule->Start_time == '08:00:00' ? 'selected' : '' }}>08:00 AM</option>
                            <option value="10:00:00" {{ $schedule->Start_time == '10:00:00' ? 'selected' : '' }}>10:00 AM</option>

                            <option value="13:00:00" {{ $schedule->Start_time == '13:00:00' ? 'selected' : '' }}>01:00 PM</option>
                            <option value="15:00:00" {{ $schedule->Start_time == '15:00:00' ? 'selected' : '' }}>03:00 PM</option>
                            <option value="17:00:00" {{ $schedule->Start_time == '17:00:00' ? 'selected' : '' }}>05:00 PM</option>
                            <option value="19:00:00" {{ $schedule->Start_time == '19:00:00' ? 'selected' : '' }}>07:00 PM</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="text-black dark:text-white">End Time</label>
                        <select id="endTime_{{ $schedule->id }}" name="End_time" class="form-control bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white" required>
                            <option value="">Select End Time</option>
                            <option value="07:55:00" {{ $schedule->End_time == '07:55:00' ? 'selected' : '' }}>07:55 AM</option>
                            <option value="09:55:00" {{ $schedule->End_time == '09:55:00' ? 'selected' : '' }}>09:55 AM</option>
                            <option value="11:55:00" {{ $schedule->End_time == '11:55:00' ? 'selected' : '' }}>11:55 AM</option>

                            <option value="14:55:00" {{ $schedule->End_time == '14:55:00' ? 'selected' : '' }}>02:55 PM</option>
                            <option value="16:55:00" {{ $schedule->End_time == '16:55:00' ? 'selected' : '' }}>04:55 PM</option>
                            <option value="18:55:00" {{ $schedule->End_time == '18:55:00' ? 'selected' : '' }}>06:55 PM</option>
                            <option value="20:55:00" {{ $schedule->End_time == '20:55:00' ? 'selected' : '' }}>08:55 PM</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="text-black dark:text-white">Room</label>
                        <input type="text" class="form-control bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white" id="Room_{{ $schedule->id }}" name="Room" value="{{ $schedule->Room }}" required>
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        <button type="button" @click="showEditModal = false" class="px-5 py-2 mr-2 bg-gray-400 text-white rounded hover:bg-gray-600 w-full sm:w-auto"> Cancel </button>                            
                        <button type="submit" class="bg-green-600 text-white px-7 py-2 rounded hover:bg-green-700 transition.opacity.duration.300ms">Update Schedule</button>
                    </div>
                </form>
            @endforeach
        </div>
    </div>
</div>

<script>
    function setCreateEndTime() {
        const startSelect = document.getElementById('createStartTime');
        const endSelect = document.getElementById('createEndTime');
        
        if (!startSelect || !endSelect) {
            console.error('Create start or end time select not found');
            return;
        }
        
        const startValue = startSelect.value;
        
        const timeMapping = {
            '06:00:00': '07:55:00',
            '08:00:00': '09:55:00', 
            '10:00:00': '11:55:00',

            '13:00:00': '14:55:00',
            '15:00:00': '16:55:00',
            '17:00:00': '18:55:00',
            '19:00:00': '20:55:00'
        };
        
        if (timeMapping[startValue]) {
            endSelect.value = timeMapping[startValue];
        } else {
            endSelect.value = '';
        }
    }
    
    function setUpdateEndTime(scheduleId) {
        const startSelect = document.getElementById('startTime_' + scheduleId);
        const endSelect = document.getElementById('endTime_' + scheduleId);
        
        if (!startSelect || !endSelect) {
            console.error('Update start or end time select not found for schedule ID:', scheduleId);
            return;
        }
        
        const startValue = startSelect.value;
        
        const timeMapping = {
            '06:00:00': '07:55:00',
            '08:00:00': '09:55:00', 
            '10:00:00': '11:55:00',

            '13:00:00': '14:55:00',
            '15:00:00': '16:55:00',
            '17:00:00': '18:55:00',
            '19:00:00': '20:55:00'
        };
        
        if (timeMapping[startValue]) {
            endSelect.value = timeMapping[startValue];
        } else {
            endSelect.value = '';
        }
    }

    function confirmUpdate() {
    DarkSwal({
        title: 'Are you sure?',
        text: 'Do you want to update this schedule?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, update it!',
        cancelButtonText: 'Cancel',
        reverseButtons: true,
        customClass: {
            confirmButton: 'bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded',
            cancelButton: 'bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('update-schedule-form').submit();
        }
    });
}

</script>
<script>
    function DarkSwal(options) {
        const isDark = document.documentElement.classList.contains('dark');

        return Swal.fire({
            background: isDark ? '#1f2937' : '#ffffff', 
            color: isDark ? '#e5e7eb' : '#111827',     
            ...options 
        });
    }
</script>
</x-admin-layout>