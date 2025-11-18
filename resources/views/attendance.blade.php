<x-admin-layout> 
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black dark:text-white leading-tight">
            {{ __('Attendance Management') }}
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
            font-size: 12px;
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
        .student-info {
            text-align: left !important;
            min-width: 120px;
            max-width: 150px;
        }
        .week-header {
            writing-mode: vertical-rl;
            text-orientation: mixed;
            min-width: 25px;
            width: 25px;
            font-size: 10px;
        }
        .attendance-checkbox {
            width: 16px;
            height: 16px;
            cursor: pointer;
        }
        .table-container {
            overflow-x: auto;
            overflow-y: auto;
            max-height: 70vh;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 20px;
        }       
        .week-column {
            min-width: 30px;
            width: 30px;
        }
        .summary-stats {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }
        .stat-card {
            background: #f8f9fa;
            padding: 10px 15px;
            border-radius: 5px;
            border: 1px solid #e9ecef;
            text-align: center;
            min-width: 100px;
        }
        .attendance-controls {
            margin-bottom: 15px;
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }
        .btn-sm {
            padding: 5px 10px;
            font-size: 12px;
            border-radius: 3px;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-success { background: #28a745; color: white; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-primary { background: #007bff; color: white; }
        .btn-secondary { background: #6c757d; color: white; }
        .btn-success:hover { background: #218838; }
        .btn-danger:hover { background: #c82333; }
        .btn-primary:hover { background: #0056b3; }
        .btn-secondary:hover { background: #545b62; }
    </style>

    <div class="container m-5 bg-white dark:bg-gray-800 rounded-lg shadow"
        x-data="{ 
            openRow: null,
            selectedWeek: '',
            attendanceData: {},
            
            toggleWeekAttendance(sectionId, week, present) {
                const checkboxes = document.querySelectorAll(`input[data-section='${sectionId}'][data-week='${week}']`);
                checkboxes.forEach(checkbox => {
                    checkbox.checked = present;
                    this.updateAttendance(checkbox);
                });
            },
            
            updateAttendance(checkbox) {
                const studentId = checkbox.dataset.studentId;
                const week = checkbox.dataset.week;
                const isPresent = checkbox.checked;
                
                // Update local data
                if (!this.attendanceData[studentId]) {
                    this.attendanceData[studentId] = {};
                }
                this.attendanceData[studentId][week] = isPresent;
                
                // Send AJAX request to update database
                fetch('{{ route('attendance.update') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        student_id: studentId,
                        week: week,
                        is_present: isPresent
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (!data.success) {
                        console.error('Failed to update attendance');
                        checkbox.checked = !isPresent; // Revert on failure
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    checkbox.checked = !isPresent; // Revert on error
                });
            },
            
            calculateAttendanceRate(studentId) {
                const studentAttendance = this.attendanceData[studentId] || {};
                const totalWeeks = 18;
                const presentWeeks = Object.values(studentAttendance).filter(present => present).length;
                return totalWeeks > 0 ? Math.round((presentWeeks / totalWeeks) * 100) : 0;
            }
        }">

        <meta name="csrf-token" content="{{ csrf_token() }}">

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

        <!-- Header Section -->
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-black dark:text-white">Class Attendance</h2>
            
            <div class="flex space-x-2">
                <a href="{{ route('attendance.refresh') }}" 
                  class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
                    Refresh Data
                </a>
            </div>
        </div>

        <!-- Attendance Sections -->
        <div class="space-y-4">
            @isset($students)
                @php
                    $groupedStudents = $students->groupBy('schedule_id');
                @endphp

                @forelse ($groupedStudents as $scheduleId => $studentsBySchedule)
                    @php 
                        $schedule = $schedules->find($scheduleId);
                        $instructor = $schedule->user;
                        $sectionId = 'section_' . $scheduleId;
                    @endphp

                    <div id="{{ $sectionId }}_container" class="border border-gray-300 rounded text-black dark:text-white bg-white dark:bg-gray-800 shadow">
                        <!-- Section Header -->
                        <div class="bg-blue-50 p-4 flex justify-between items-center cursor-pointer bg-white dark:bg-gray-800 "
                            @click="openRow === '{{ $sectionId }}' ? openRow = null : openRow = '{{ $sectionId }}'">
                            <div>
                                <h4 class="font-medium text-lg bg-white dark:bg-gray-800 ">{{ $schedule->Section }} - {{ $schedule->Subject }}</h4>
                                <p class="text-sm bg-white dark:bg-gray-800 ">{{ $instructor->name }} | {{ $studentsBySchedule->count() }} students</p>
                            </div>
                            <div class="flex items-center space-x-2">
                                <!-- Print button for this section; stop propagation so it doesn't toggle the dropdown -->
                                <button @click.stop="" onclick="printSection('{{ $sectionId }}')" class="btn-sm btn-primary" title="Print this section">Print</button>
                                <span class="text-gray-500" x-show="openRow !== '{{ $sectionId }}'">▼</span>
                                <span class="text-gray-500" x-show="openRow === '{{ $sectionId }}'">▲</span>
                            </div>
                        </div>

                        <!-- Section Content -->
                        <div x-show="openRow === '{{ $sectionId }}'" x-transition class="p-4">
                            
                            <!-- Quick Attendance Controls -->
                            @if(auth()->user()->role === 'Faculty')
                                <div class="attendance-controls mb-4">
                                    <label class="font-medium text-black dark:text-white">Quick Actions for Week:</label>
                                    <select x-model="selectedWeek" class="border border-gray-300 rounded px-3 py-1 text-sm text-black dark:text-white bg-white dark:bg-gray-800">
                                        <option value="">Select Week</option>
                                        @for($i = 1; $i <= 18; $i++)
                                            <option value="{{ $i }}">Week {{ $i }}</option>
                                        @endfor
                                    </select>
                                    
                                    <button @click="selectedWeek && toggleWeekAttendance('{{ $sectionId }}', selectedWeek, true)" 
                                            :disabled="!selectedWeek"
                                            class="btn-sm btn-success">
                                        Mark All Present
                                    </button>
                                    
                                    <button @click="selectedWeek && toggleWeekAttendance('{{ $sectionId }}', selectedWeek, false)" 
                                            :disabled="!selectedWeek"
                                            class="btn-sm btn-danger">
                                        Mark All Absent
                                    </button>
                                </div>
                            @endif

                            <!-- Summary Statistics -->
                            <div class="summary-stats mb-4">
                                @php
                                    $totalStudents = $studentsBySchedule->count();
                                    $activeStudents = $studentsBySchedule->where('status', 'Active')->count();
                                @endphp
                                
                                <div class="stat-card bg-white dark:bg-gray-800 ">
                                    <div class="font-bold text-blue-600 bg-white dark:bg-gray-800 ">{{ $totalStudents }}</div>
                                    <div class="text-xs text-black dark:text-white">Total Students</div>
                                </div>
                                <div class="stat-card bg-white dark:bg-gray-800 ">
                                    <div class="font-bold text-green-600 bg-white dark:bg-gray-800 ">{{ $activeStudents }}</div>
                                    <div class="text-xs text-black dark:text-white">Active Students</div>
                                </div>
                                <div class="stat-card bg-white dark:bg-gray-800 ">
                                    <div class="font-bold text-orange-600 bg-white dark:bg-gray-800 ">18</div>
                                    <div class="text-xs text-black dark:text-white">Total Weeks</div>
                                </div>
                            </div>

                            <!-- Attendance Table -->
                            <div class="table-container bg-white dark:bg-gray-800">
                                <table class="w-full">
                                    <thead class="bg-blue-600 dark:bg-blue-700 text-white">
                                        <tr>
                                            <th class="student-info sticky left-0 bg-blue-600 dark:bg-blue-700 text-white z-10">Student #</th>
                                            <th class="student-info sticky left-[80px] bg-blue-600 dark:bg-blue-700 text-white z-10">Student Name</th>
                                            <th class="student-info sticky left-[200px] bg-blue-600 dark:bg-blue-700 text-white z-10">Status</th>
                                            @for($week = 1; $week <= 18; $week++)
                                                <th class="week-header week-column">
                                                    <div class="week-header text-black dark:text-white">W{{ $week }}</div>
                                                </th>
                                            @endfor
                                            <th class="week-column">Rate %</th>                                        
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($studentsBySchedule as $student)
                                            <tr>
                                                <!-- Student Info (Sticky Columns) -->
                                                <td class="student-info left-0 text-black dark:text-white border-r-2 border-gray-300 z-10 font-medium">
                                                    {{ $student->student_id }}
                                                </td>
                                                <td class="student-info left-0 text-black dark:text-white border-r-2 border-gray-300 z-10" style="left: 80px;">
                                                    <div class="truncate" title="{{ $student->fullname }}">
                                                        {{ $student->fullname }}
                                                    </div>
                                                </td>
                                                <td class="student-info left-0 text-black dark:text-white border-r-2 border-gray-300 z-10" style="left: 230px;">
                                                    <span class="px-2 py-1 rounded-full text-xs {{ $student->status === 'Active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                        {{ $student->status }}
                                                    </span>
                                                </td>

                                                <!-- Attendance Checkboxes -->
                                                @if(auth()->user()->role === 'Faculty')

                                                    @for($week = 1; $week <= 18; $week++)
                                                        <td class="week-column">
                                                            @if($student->status === 'Active')
                                                                <input type="checkbox" 
                                                                    class="attendance-checkbox"
                                                                    data-student-id="{{ $student->id }}"
                                                                    data-week="{{ $week }}"
                                                                    data-section="{{ $sectionId }}"
                                                                    @change="updateAttendance($event.target)"
                                                                    {{ isset($attendanceRecords[$student->id][$week]) && $attendanceRecords[$student->id][$week] ? 'checked' : '' }}>
                                                            @else
                                                                <span class="text-gray-400">—</span>
                                                            @endif
                                                        </td>
                                                    @endfor

                                                    <!-- Attendance Rate -->
                                                    <td class="week-column font-medium">
                                                        @if($student->status === 'Active')
                                                            @php
                                                                $attendanceCount = 0;
                                                                for($w = 1; $w <= 18; $w++) {
                                                                    if(isset($attendanceRecords[$student->id][$w]) && $attendanceRecords[$student->id][$w]) {
                                                                        $attendanceCount++;
                                                                    }
                                                                }
                                                                $attendanceRate = round(($attendanceCount / 18) * 100);
                                                            @endphp
                                                            <span class="px-2 py-1 rounded text-xs {{ $attendanceRate >= 75 ? 'bg-green-100 text-green-800' : ($attendanceRate >= 50 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                                                {{ $attendanceRate }}%
                                                            </span>
                                                        @else
                                                            <span class="text-gray-400">—</span>
                                                        @endif
                                                    </td>
                                                @endif
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Section Summary -->
                            <div class="mt-4 p-3 bg-white dark:bg-gray-800  rounded">
                                @php
                                    $activeSectionStudents = $studentsBySchedule->where('status', 'Active');
                                    $totalActiveInSection = $activeSectionStudents->count();
                                    $sectionAttendanceTotal = 0;
                                    $weeklyStats = [];
                                    
                                    for($week = 1; $week <= 18; $week++) {
                                        $presentCount = 0;
                                        foreach($activeSectionStudents as $student) {
                                            if(isset($attendanceRecords[$student->id][$week]) && $attendanceRecords[$student->id][$week]) {
                                                $presentCount++;
                                            }
                                        }
                                        $weeklyStats[$week] = $totalActiveInSection > 0 ? round(($presentCount / $totalActiveInSection) * 100) : 0;
                                        $sectionAttendanceTotal += $weeklyStats[$week];
                                    }
                                    $overallSectionRate = $totalActiveInSection > 0 ? round($sectionAttendanceTotal / 18) : 0;
                                @endphp
                                
                                <h5 class="font-medium mb-2 text-black dark:text-white">Section Summary</h5>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-2 text-sm">
                                    <div class="text-black dark:text-white bg-white dark:bg-gray-800">Active Students: <strong>{{ $totalActiveInSection }}</strong></div>
                                    <div class="text-black dark:text-white bg-white dark:bg-gray-800">Overall Attendance: <strong>{{ $overallSectionRate }}%</strong></div>
                                    <div class="text-black dark:text-white bg-white dark:bg-gray-800">Best Week: <strong>Week {{ array_search(max($weeklyStats), $weeklyStats) }} ({{ max($weeklyStats) }}%)</strong></div>
                                    <div class="text-black dark:text-white bg-white dark:bg-gray-800">Lowest Week: <strong>Week {{ array_search(min($weeklyStats), $weeklyStats) }} ({{ min($weeklyStats) }}%)</strong></div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-gray-500 py-8">
                        <p>No sections found.</p>
                    </div>
                @endforelse
            @else
                <div class="text-center text-gray-500 py-8">
                    <p>No student data available.</p>
                </div>
            @endisset
        </div>
    </div>

    <script>
        // Individual student attendance functions
        function markAllPresent(studentId) {
            const checkboxes = document.querySelectorAll(`input[data-student-id='${studentId}']`);
            checkboxes.forEach(checkbox => {
                checkbox.checked = true;
                // Trigger the Alpine.js method
                const alpineData = checkbox.closest('[x-data]').__x.$data;
                alpineData.updateAttendance(checkbox);
            });
        }

        function markAllAbsent(studentId) {
            const checkboxes = document.querySelectorAll(`input[data-student-id='${studentId}']`);
            checkboxes.forEach(checkbox => {
                checkbox.checked = false;
                // Trigger the Alpine.js method
                const alpineData = checkbox.closest('[x-data]').__x.$data;
                alpineData.updateAttendance(checkbox);
            });
        }

        // Initialize attendance data from existing records
        document.addEventListener('DOMContentLoaded', function() {
            const alpineComponent = document.querySelector('[x-data]');
            if (alpineComponent && alpineComponent.__x) {
                const attendanceData = {};
                
                // Load existing attendance data
                @foreach($students ?? [] as $student)
                    attendanceData[{{ $student->id }}] = {};
                    @for($week = 1; $week <= 18; $week++)
                        attendanceData[{{ $student->id }}][{{ $week }}] = {{ isset($attendanceRecords[$student->id][$week]) && $attendanceRecords[$student->id][$week] ? 'true' : 'false' }};
                    @endfor
                @endforeach
                
                alpineComponent.__x.$data.attendanceData = attendanceData;
            }
        });

        // Auto-save functionality
        let saveTimeout;
        function scheduleAutoSave() {
            clearTimeout(saveTimeout);
            saveTimeout = setTimeout(function() {
                // Could implement periodic save here if needed
                console.log('Auto-save triggered');
            }, 5000);
        }


        // Print a single section (dropdown) by opening a print-friendly window
        function printSection(sectionId) {
            try {
                const containerId = sectionId + '_container';
                const elem = document.getElementById(containerId);
                if (!elem) {
                    alert('Unable to find the section to print.');
                    return;
                }

                // Get the current date
                const currentDate = new Date().toLocaleDateString('en-US', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });

                // Extract section information
                const sectionHeader = elem.querySelector('h4') ? elem.querySelector('h4').innerText : '';
                const instructorInfo = elem.querySelector('p') ? elem.querySelector('p').innerText : '';

                // Clone the table to modify for printing
                const table = elem.querySelector('table').cloneNode(true);
                
                // Process checkboxes to show ✓ or - instead
                table.querySelectorAll('.attendance-checkbox').forEach(checkbox => {
                    const td = checkbox.closest('td');
                    td.innerHTML = checkbox.checked ? '✓' : '-';
                });

                // Get the processed table HTML
                const tableHtml = table.outerHTML;

                // Get summary section
                const summaryHtml = elem.querySelector('.mt-4.p-3') ? elem.querySelector('.mt-4.p-3').outerHTML : '';

                // Create the header content
               // Create the header content (safe — uses DOM values instead of Blade var)
              const headerContent = `
                  <div class="print-header">
                     <h1>${sectionHeader}</h1>
                   <p>Student Attendance Report</p>
                   <p>${instructorInfo}</p>
                   </div>
                 <div class="print-date">
                  <p>Date Printed: ${currentDate}</p>
                 </div>
                      `;


                // Print-only styles
                const styles = `
                    <style>
                        @page { margin: 0.5in; }
                        body { 
                            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif;
                            padding: 20px;
                            color: #111;
                            background: #fff;
                            line-height: 1.4;
                        }
                        .print-header {
                            text-align: center;
                            margin-bottom: 20px;
                            border-bottom: 2px solid #333;
                            padding-bottom: 10px;
                        }
                        .print-header h1 {
                            font-size: 18px;
                            font-weight: bold;
                            margin: 0 0 5px 0;
                        }
                        .print-header p {
                            font-size: 14px;
                            margin: 0;
                            color: #555;
                        }
                        .print-date {
                            text-align: right;
                            font-size: 12px;
                            color: #666;
                            margin-bottom: 15px;
                        }
                        table {
                            width: 100%;
                            border-collapse: collapse;
                            font-size: 11px;
                            margin-bottom: 20px;
                            page-break-inside: auto;
                            border: 1px solid #000;
                        }
                        thead {
                            display: table-header-group;
                        }
                        tr { 
                            page-break-inside: avoid; 
                        }
                        thead th {
                            background: #1d4ed8 !important;
                            color: #fff !important;
                            padding: 8px;
                            font-weight: bold;
                            text-align: left;
                            border: 1px solid #000;
                        }
                        td {
                            padding: 4px;
                            border: 1px solid #000;
                            text-align: center;
                            font-size: 9px;
                        }
                        .student-info { 
                            min-width: 100px;
                            text-align: left !important;
                            padding: 4px;
                            font-size: 9px;
                        }
                        @media print {
                            td.student-info {
                                max-width: 120px;
                                overflow: hidden;
                                text-overflow: ellipsis;
                                white-space: nowrap;
                            }
                        }
                        .table-wrapper {
                            width: 100%;
                            margin-bottom: 20px;
                            overflow-x: auto;
                        }
                        .status-cell {
                            text-align: center;
                            padding: 4px 8px;
                        }
                        .rate-cell {
                            text-align: center;
                            font-weight: bold;
                        }
                        .week-header {
                            writing-mode: vertical-rl;
                            text-orientation: mixed;
                            width: 12px !important;
                            min-width: 12px !important;
                            font-size: 8px;
                            white-space: nowrap;
                            padding: 2px 1px !important;
                            overflow: hidden;
                        }
                        @media print {
                            .week-column {
                                width: 12px !important;
                                min-width: 12px !important;
                                max-width: 12px !important;
                                padding: 1px !important;
                                font-size: 8px;
                            }
                            td.week-column {
                                text-align: center;
                                font-size: 8px;
                                padding: 1px !important;
                            }
                            th.week-header .week-header {
                                font-size: 7px;
                            }
                        }
                        .attendance-checkbox {
                            display: none;
                        }
                        .attendance-mark {
                            display: inline-block;
                            width: 12px;
                            height: 12px;
                            text-align: center;
                            line-height: 12px;
                        }
                        @media print {
                            input[type="checkbox"] {
                                display: none;
                            }
                            td.week-column:has(input[type="checkbox"]:checked)::after {
                                content: "•";
                                font-size: 8px;
                                font-weight: bold;
                            }
                            td.week-column:has(input[type="checkbox"]:not(:checked))::after {
                                content: "-";
                                font-size: 8px;
                            }
                            td.week-column {
                                line-height: 1;
                                vertical-align: middle;
                            }
                        }
                        .summary-section {
                            margin-top: 20px;
                            border-top: 1px solid #ccc;
                            padding-top: 15px;
                            font-size: 12px;
                        }
                        .stat-card {
                            display: inline-block;
                            margin-right: 20px;
                            padding: 5px 10px;
                            background: #f8f9fa;
                            border: 1px solid #e9ecef;
                            border-radius: 4px;
                        }
                        @media print {
                            body { margin: 0; background: #fff; }
                            thead th { background-color: #1d4ed8 !important; color: #fff !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
                            .no-print { display: none !important; }
                            table { page-break-inside: auto; }
                            tr { page-break-inside: avoid; page-break-after: auto; }
                            thead { display: table-header-group; }
                            tfoot { display: table-footer-group; }
                        }
                    </style>
                `;

                // Compose printable HTML with exact table information
                const printContent = `
                    ${headerContent}
                    <div class="table-wrapper">
                        ${tableHtml}
                    </div>
                    <div class="summary-wrapper">
                        ${summaryHtml}
                    </div>
                `;

                const printWindow = window.open('', '_blank');
                printWindow.document.open();
                printWindow.document.write(`<!doctype html><html><head><meta charset="utf-8"><title>Attendance Report</title>${styles}</head><body>${printContent}</body></html>`);
                printWindow.document.close();

                printWindow.focus();
                setTimeout(() => {
                    printWindow.print();
                }, 300);
            } catch (err) {
                console.error('Print error:', err);
                alert('An error occurred while preparing the print view.');
            }
        }

    </script>
</x-admin-layout>