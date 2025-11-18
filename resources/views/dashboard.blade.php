<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <style>
        .container {
            width: 100%;
            max-width: 100%;
            border-radius: 2px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            transition: opacity 300ms;
        }

        .main-content {
            width: 100%;
            max-width: 100%;
            max-height: 100%;
            padding: 20px;
            margin-left: 0;
            background: ;
            transition: margin-left 0.3s ease-in-out;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 5px;
            text-align: center;
        }

        th {
            font-weight: bold;
        }

        .chart-label {
            margin: 10px;
            height: 220px;
            align-items: center;
            background: blue;

        }

        .chart {
            width: 510px;
            height: 255px;
            float: center;
        }

        .chart-labels {
            display: flex;
            flex-direction: column;
            align-items: right;
            justify-content: center;
            min-width: 200px;
            font-size: 12.5px;
        }

        .stat-card {
            width: 100%;
            height: 150px;
            display: flex;
        }
    </style>
    <div class="p-6">
        @if(auth()->user()->role === 'Super Admin' || auth()->user()->role === 'Admin' || auth()->user()->role === 'Secretary' || auth()->user()->role === 'Supervisor')
            <div
                class="grid grid-cols-1 lg:grid-cols-3 gap-2 mb-6 p-6 bg-white dark:bg-gray-800 rounded-lg shadow flex flex-col">
                <!-- User Info -->
                <section class="p-6 bg-white dark:bg-gray-800 rounded-lg flex flex-col">
                    <h1 class="text-lg font-semibold text-gray-700 mb-3 flex items-center gap-2 dark:text-white">
                        <img src="{{ Auth::user()->image ? asset('storage/' . Auth::user()->image) : asset('images/default-user.png') }}"
                            class="h-12 w-12 rounded-full object-cover mr-2" />
                        {{ Auth::user()->employeeID }} - {{ Auth::user()->name }}
                    </h1>
                    <p class="text-black mb-2 dark:text-white text-s">Bachelor of Science in Information Technology Faculty
                    </p>
                    <p class="text-black dark:text-white"><strong>Email:</strong> {{ Auth::user()->email }}</p>
                </section>
                <div class="float-right">
                    <div class="chart col-span-2 grid grid-cols-2 gap-2 mt-3">
                        <div class="col-span-2 grid grid-cols-2 gap-2 float-right">
                            <div class="rounded-lg p-5 text-center">
                                <p class="mb-5">Teacher's Major</p>
                                <ul id="deptChartLabels" class="chart-labels text-sm"></ul>
                            </div>
                            <div class="rounded-lg p-5 text-center">
                                <canvas id="deptChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="bg-  rounded-2xl p-6">
                        <h3 class="text-lg font-semibold mb-4">System Logs Per Day</h3>
                        <canvas id="activityLogLineChart" style="width:100%;max-width:700px;height:300px;"></canvas>
                    </div>
                </div>
            </div>
        @endif
        @if(auth()->user()->role === 'Faculty')
            <div
                class="grid grid-cols-1 lg:grid-cols-2 gap-2 mb-6 p-6 bg-white dark:bg-gray-800 rounded-lg shadow flex flex-col">
                <!-- User Info -->
                <section class="p-6 bg-white dark:bg-gray-800 rounded-lg flex flex-col">
                    <h1 class="text-lg font-semibold text-gray-700 mb-3 flex items-center gap-2 dark:text-white">
                        <img src="{{ Auth::user()->image ? asset('storage/' . Auth::user()->image) : asset('images/default-user.png') }}"
                            class="h-12 w-12 rounded-full object-cover mr-2" />
                        {{ Auth::user()->employeeID }} - {{ Auth::user()->name }}
                    </h1>
                    <p class="text-black mb-2 dark:text-white text-s">Bachelor of Science in Information Technology Faculty
                    </p>
                    <p class="text-black dark:text-white"><strong>Email:</strong> {{ Auth::user()->email }}</p>
                    <p class="text-black dark:text-white"><strong>Major:</strong> {{ Auth::user()->department }}</p>
                    <p class="text-black mb-4 dark:text-white"><strong>Specialization:</strong>
                        {{ Auth::user()->specialization }}</p>
                </section>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
                    <!-- Sections -->
                    <div class="p-4 bg-gray-50 rounded-xl shadow bg-gray-100 dark:bg-gray-700 ">
                        <h3 class="text-black dark:text-white">Sections</h3>
                        <p class="text-2xl font-bold text-red-600">{{ $schedules->pluck('Section')->unique()->count() }}</p>
                    </div>

                    <!-- Subjects -->
                    <div class="p-4 bg-gray-50 rounded-xl shadow bg-gray-100 dark:bg-gray-700 ">
                        <h3 class="text-black dark:text-white">Subjects</h3>
                        <p class="text-2xl font-bold text-red-600">{{ $schedules->pluck('Subject')->unique()->count() }}</p>
                    </div>

                    <!-- My Classes -->
                    <div class="p-4 bg-gray-50 rounded-xl shadow bg-gray-100 dark:bg-gray-700 ">
                        <h3 class="text-black dark:text-white">My Classes</h3>
                        <p class="text-2xl font-bold text-red-600">{{ $schedules->count() }}</p>
                    </div>

                    <!-- Head to Teacher -->
                    <div class="p-4 bg-gray-50 rounded-xl shadow bg-gray-100 dark:bg-gray-700 ">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-black dark:text-white text-sm">Head Evaluation<br>Average Rating</h3>
                                <p class="text-2xl font-bold text-green-600">
                                    {{ number_format($averageHead, 2) }}
                                </p>
                            </div>
                            <div class="w-16 h-16">
                                <canvas id="avgRatingChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Self Evaluation -->
                    <div class="p-4 bg-gray-50 rounded-xl shadow bg-gray-100 dark:bg-gray-700 ">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-black dark:text-white text-sm">Self Evaluation<br>Average Rating</h3>
                                <p class="text-2xl font-bold text-blue-600">
                                    {{ number_format($averageSelf, 2) }}
                                </p>
                            </div>
                            <div class="w-16 h-16">
                                <canvas id="selfEvalChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Peer to Peer -->
                    <div class="p-4 bg-gray-50 rounded-xl shadow bg-gray-100 dark:bg-gray-700 ">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-black dark:text-white text-sm">Faculty Evaluation<br>Average Rating</h3>
                                <p class="text-2xl font-bold text-purple-600">
                                    {{ number_format($averagePeer, 2) }}
                                </p>
                            </div>
                            <div class="w-16 h-16">
                                <canvas id="peerEvalChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if(auth()->user()->role === 'Faculty')
            <section class="p-6 rounded-2xl shadow flex flex-col bg-white dark:bg-gray-800">
                <h6 class="text-xl font-semibold text-black dark:text-white mb-4">
                    AI Evaluation Insights
                </h6>

                <div class="flex space-x-6 pb-4 float-center">
                    <!-- Bar Chart -->
                    <div class="min-w-[500px] w-[50px] h-[500px] bg-gray-50 dark:bg-gray-700 rounded-xl p-4 ml-10">
                        <canvas id="barChart"></canvas>
                    </div>

                    <!-- Line Chart -->
                    <div class="min-w-[500px] w-[550px] h-[500px] bg-gray-50 dark:bg-gray-700 rounded-xl p-4">
                        <canvas id="lineChart"></canvas>
                    </div>

                    <!-- Radar Chart -->
                    <div class="min-w-[500px] w-[550px] h-[500px] bg-gray-50 dark:bg-gray-700 rounded-xl p-4">
                        <canvas id="radarChart"></canvas>
                    </div>
                </div>
            </section>

            @php
                $defaultScores = [
                    'INSTRUCTIONAL COMPETENCE' => 0,
                    'PROFESSIONAL GROWTH' => 0,
                    'PUNCTUALITY AND ATTENDANCE' => 0,
                    'RECORDS DATA MANAGEMENT' => 0,
                    'SCHOOL/COMMUNITY PROGRAMS' => 0,
                    'PROFESSIONAL ATTITUDE AND BEHAVIOR' => 0,
                    'PLUS FACTOR' => 0,
                ];

                $headScores = $headSectionScores ?? $defaultScores;
                $peerScores = $peerSectionScores ?? $defaultScores;
                $selfScores = $selfSectionScores ?? $defaultScores;
            @endphp

            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const sectionLabels = @json(array_keys($defaultScores));
                    const headData = @json(array_values($headScores));
                    const peerData = @json(array_values($peerScores));
                    const selfData = @json(array_values($selfScores));

                    let barChart, lineChart, radarChart;

                    function getChartColors() {
                        const isDark = document.documentElement.classList.contains('dark');
                        return {
                            textColor: isDark ? '#ffffff' : '#000000',
                            gridColor: isDark ? 'rgba(255,255,255,0.1)' : 'rgba(0,0,0,0.1)',
                            tooltipBg: isDark ? '#1f2937' : '#374151'
                        };
                    }

                    function createCharts() {
                        const colors = getChartColors();

                        const baseOptions = {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    labels: {
                                        color: colors.textColor,
                                        font: {
                                            size: 12
                                        }
                                    }
                                },
                                tooltip: {
                                    backgroundColor: colors.tooltipBg,
                                    titleColor: '#ffffff',
                                    bodyColor: '#ffffff',
                                    borderColor: colors.gridColor,
                                    borderWidth: 1
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    max: 10,
                                    grid: { color: colors.gridColor },
                                    ticks: {
                                        color: colors.textColor,
                                        font: {
                                            size: 11
                                        }
                                    },
                                    title: {
                                        display: false
                                    }
                                },
                                x: {
                                    ticks: {
                                        color: colors.textColor,
                                        font: {
                                            size: 10
                                        },
                                        maxRotation: 45,
                                        minRotation: 45
                                    },
                                    grid: { color: colors.gridColor }
                                }
                            }
                        };

                        // BAR CHART
                        if (barChart) barChart.destroy();
                        barChart = new Chart(document.getElementById('barChart'), {
                            type: 'bar',
                            data: {
                                labels: sectionLabels,
                                datasets: [
                                    {
                                        label: 'Head Evaluation',
                                        data: headData,
                                        backgroundColor: 'rgba(59,130,246,0.7)',
                                        borderColor: 'rgba(37,99,235,1)',
                                        borderWidth: 1,
                                        borderRadius: 6
                                    },
                                    {
                                        label: 'Peer Evaluation',
                                        data: peerData,
                                        backgroundColor: 'rgba(234,179,8,0.7)',
                                        borderColor: 'rgba(202,138,4,1)',
                                        borderWidth: 1,
                                        borderRadius: 6
                                    },
                                    {
                                        label: 'Self Evaluation',
                                        data: selfData,
                                        backgroundColor: 'rgba(16,185,129,0.7)',
                                        borderColor: 'rgba(5,150,105,1)',
                                        borderWidth: 1,
                                        borderRadius: 6
                                    }
                                ]
                            },
                            options: baseOptions
                        });

                        // LINE CHART
                        if (lineChart) lineChart.destroy();
                        lineChart = new Chart(document.getElementById('lineChart'), {
                            type: 'line',
                            data: {
                                labels: sectionLabels,
                                datasets: [
                                    {
                                        label: 'Head Evaluation',
                                        data: headData,
                                        borderColor: 'rgba(37,99,235,1)',
                                        backgroundColor: 'rgba(59,130,246,0.25)',
                                        tension: 0.3,
                                        fill: true,
                                        borderWidth: 2
                                    },
                                    {
                                        label: 'Peer Evaluation',
                                        data: peerData,
                                        borderColor: 'rgba(202,138,4,1)',
                                        backgroundColor: 'rgba(234,179,8,0.25)',
                                        tension: 0.3,
                                        fill: true,
                                        borderWidth: 2
                                    },
                                    {
                                        label: 'Self Evaluation',
                                        data: selfData,
                                        borderColor: 'rgba(5,150,105,1)',
                                        backgroundColor: 'rgba(16,185,129,0.25)',
                                        tension: 0.3,
                                        fill: true,
                                        borderWidth: 2
                                    }
                                ]
                            },
                            options: baseOptions
                        });

                        // RADAR CHART
                        if (radarChart) radarChart.destroy();
                        radarChart = new Chart(document.getElementById('radarChart'), {
                            type: 'radar',
                            data: {
                                labels: sectionLabels,
                                datasets: [
                                    {
                                        label: 'Head Evaluation',
                                        data: headData,
                                        backgroundColor: 'rgba(59,130,246,0.2)',
                                        borderColor: 'rgba(37,99,235,1)',
                                        borderWidth: 2,
                                        pointBackgroundColor: 'rgba(37,99,235,1)',
                                        pointBorderColor: '#fff',
                                        pointHoverBackgroundColor: '#fff',
                                        pointHoverBorderColor: 'rgba(37,99,235,1)'
                                    },
                                    {
                                        label: 'Peer Evaluation',
                                        data: peerData,
                                        backgroundColor: 'rgba(234,179,8,0.2)',
                                        borderColor: 'rgba(202,138,4,1)',
                                        borderWidth: 2,
                                        pointBackgroundColor: 'rgba(202,138,4,1)',
                                        pointBorderColor: '#fff',
                                        pointHoverBackgroundColor: '#fff',
                                        pointHoverBorderColor: 'rgba(202,138,4,1)'
                                    },
                                    {
                                        label: 'Self Evaluation',
                                        data: selfData,
                                        backgroundColor: 'rgba(16,185,129,0.2)',
                                        borderColor: 'rgba(5,150,105,1)',
                                        borderWidth: 2,
                                        pointBackgroundColor: 'rgba(5,150,105,1)',
                                        pointBorderColor: '#fff',
                                        pointHoverBackgroundColor: '#fff',
                                        pointHoverBorderColor: 'rgba(5,150,105,1)'
                                    }
                                ]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                scales: {
                                    r: {
                                        beginAtZero: true,
                                        max: 10,
                                        grid: { color: colors.gridColor },
                                        angleLines: { color: colors.gridColor },
                                        pointLabels: {
                                            color: colors.textColor,
                                            font: {
                                                size: 10
                                            }
                                        },
                                        ticks: {
                                            color: colors.textColor,
                                            backdropColor: 'transparent',
                                            font: {
                                                size: 10
                                            }
                                        }
                                    }
                                },
                                plugins: {
                                    legend: {
                                        labels: {
                                            color: colors.textColor,
                                            font: {
                                                size: 12
                                            }
                                        }
                                    },
                                    tooltip: {
                                        backgroundColor: colors.tooltipBg,
                                        titleColor: '#ffffff',
                                        bodyColor: '#ffffff',
                                        borderColor: colors.gridColor,
                                        borderWidth: 1
                                    }
                                }
                            }
                        });
                    }

                    // Initial chart creation
                    createCharts();

                    // Watch for dark mode changes
                    const observer = new MutationObserver(function (mutations) {
                        mutations.forEach(function (mutation) {
                            if (mutation.attributeName === 'class') {
                                createCharts();
                            }
                        });
                    });

                    observer.observe(document.documentElement, {
                        attributes: true,
                        attributeFilter: ['class']
                    });
                });
            </script>
        @endif

        <br>
        <!-- Charts Section -->
        <div class="p-6 bg-white dark:bg-gray-800 rounded-lg shadow">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <!-- Bulletin Board Section -->
                <!-- Bulletin Board Section with Enhanced Validation -->


                <div class="grid grid-cols-1 gap-6">
                    <div class="rounded-2xl shadow p-6">
                        <h3 class="text-lg text-black dark:text-white">📌 Bulletin Board</h3>

                        {{-- Form for posting --}}
                        @if(auth()->user()->role === 'Super Admin' || auth()->user()->role === 'Admin' || auth()->user()->role === 'Supervisor')
                            <form id="bulletinForm" action="{{ route('bulletins.store') }}" method="POST"
                                class="mb-6 space-y-2">
                                @csrf

                                {{-- Title Input --}}
                                <div>
                                    <input type="text" name="title" id="bulletinTitle" placeholder="Title *"
                                        class="w-full border rounded p-2 text-black dark:text-white bg-white dark:bg-gray-800 @error('title') border-red-500 @enderror"
                                        value="{{ old('title') }}" required>
                                    @error('title')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Message Textarea --}}
                                <div>
                                    <textarea name="message" id="bulletinMessage" placeholder="Message *"
                                        class="w-full border rounded p-2 text-black dark:text-white bg-white dark:bg-gray-800 @error('message') border-red-500 @enderror"
                                        rows="3" required>{{ old('message') }}</textarea>
                                    @error('message')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Type Select --}}
                                <div>
                                    <select name="type" id="bulletinType"
                                        class="w-full bg-gray border bg-white dark:bg-gray-800 rounded p-2 @error('type') border-red-500 @enderror"
                                        required>
                                        <option value="" disabled {{ old('type') ? '' : 'selected' }}>Select Type *</option>
                                        <option class="text-blue-600" value="info" {{ old('type') == 'info' ? 'selected' : '' }}>Info (Blue)</option>
                                        <option class="text-green-600" value="success" {{ old('type') == 'success' ? 'selected' : '' }}>Success (Green)</option>
                                        <option class="text-yellow-600" value="warning" {{ old('type') == 'warning' ? 'selected' : '' }}>Warning (Yellow)</option>
                                        <option class="text-red-600" value="danger" {{ old('type') == 'danger' ? 'selected' : '' }}>Danger (Red)</option>
                                    </select>
                                    @error('type')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <button type="submit"
                                    class="bg-blue-500 hover:bg-blue-600 px-4 py-2 rounded mt-3 text-white transition-colors">
                                    Post Bulletin
                                </button>
                            </form>
                        @endif

                        {{-- Display bulletins --}}
                        <div class="space-y-4">
                            @foreach($bulletins as $bulletin)
                                        <div class="p-4 border-l-4 bg-gray
                                @if($bulletin->type == 'info') border-blue-500 bg-blue-50 text-blue-800
                                @elseif($bulletin->type == 'success') border-green-500 bg-green-50 text-green-800
                                @elseif($bulletin->type == 'warning') border-yellow-500 bg-yellow-50 text-yellow-800
                                @elseif($bulletin->type == 'danger') border-red-500 bg-red-50 text-red-800
                                @endif
                                rounded flex justify-between items-center">
                                            <div>
                                                <p class="font-medium">{{ $bulletin->title }} - {{ $bulletin->message }}</p>
                                                <span class="text-xs text-gray-500">Posted:
                                                    {{ $bulletin->created_at->format('M d, Y h:i A') }}</span>
                                            </div>
                                            @if(auth()->user()->role === 'Super Admin' || auth()->user()->role === 'Admin' || auth()->user()->role === 'Supervisor')
                                                <form action="{{ route('bulletins.destroy', $bulletin->id) }}" method="POST"
                                                    class="delete-bulletin-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="ml-2 bg-red-500 hover:bg-red-700 text-white px-3 py-1 rounded">
                                                        <ion-icon name="trash-sharp"></ion-icon>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Enhanced SweetAlert Script --}}
                <script>
                    document.addEventListener("DOMContentLoaded", function () {
                        const isDark = document.documentElement.classList.contains('dark');

                        // Show success/error alerts from session
                        @if (session('success') || session('error'))
                            const title = `{{ session('success') ? "Success!" : "Error!" }}`;
                            const message = `{{ session('success') ?? session('error') }}`;
                            const icon = `{{ session('success') ? "success" : "error" }}`;

                            Swal.fire({
                                title: title,
                                text: message,
                                icon: icon,
                                confirmButtonText: 'OK',
                                timer: 3000,
                                timerProgressBar: true,
                                background: isDark ? '#1f2937' : '#ffffff',
                                color: isDark ? '#e5e7eb' : '#111827',
                                customClass: {
                                    confirmButton: 'bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded'
                                }
                            });
                        @endif

        // Form validation before submit
        const bulletinForm = document.getElementById('bulletinForm');
                        if (bulletinForm) {
                            bulletinForm.addEventListener('submit', function (e) {
                                const title = document.getElementById('bulletinTitle').value.trim();
                                const message = document.getElementById('bulletinMessage').value.trim();
                                const type = document.getElementById('bulletinType').value;

                                if (!title || !message || !type) {
                                    e.preventDefault();
                                    Swal.fire({
                                        title: 'Required Fields Missing',
                                        text: 'Please fill in all required fields (Title, Message, and Type)',
                                        icon: 'warning',
                                        confirmButtonText: 'OK',
                                        background: isDark ? '#1f2937' : '#ffffff',
                                        color: isDark ? '#e5e7eb' : '#111827',
                                        customClass: {
                                            confirmButton: 'bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded'
                                        }
                                    });
                                }
                            });
                        }

                        // Confirm delete with SweetAlert
                        const deleteForms = document.querySelectorAll('.delete-bulletin-form');
                        deleteForms.forEach(form => {
                            form.addEventListener('submit', function (e) {
                                e.preventDefault();
                                Swal.fire({
                                    title: 'Are you sure?',
                                    text: "You won't be able to revert this!",
                                    icon: 'warning',
                                    showCancelButton: true,
                                    confirmButtonColor: '#ef4444',
                                    cancelButtonColor: '#6b7280',
                                    confirmButtonText: 'Yes, delete it!',
                                    cancelButtonText: 'Cancel',
                                    background: isDark ? '#1f2937' : '#ffffff',
                                    color: isDark ? '#e5e7eb' : '#111827'
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        form.submit();
                                    }
                                });
                            });
                        });
                    });
                </script>



                @if(auth()->user()->role === 'Faculty')
                    <section
                        class="p-6 rounded-2xl shadow bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800">
                        <div class="mb-4 flex items-center justify-between">
                            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">
                                AI-Generated Recommendations
                            </h2>
                        </div>

                        <div
                            class="mt-4 bg-white dark:bg-gray-900 rounded-2xl shadow-inner max-h-[500px] overflow-y-auto p-6 custom-scrollbar">
                            <ul class="space-y-6">
                                @foreach (['head' => 'Head Evaluation', 'peer' => 'Faculty Evaluation', 'self' => 'Self Evaluation'] as $key => $title)
                                    @php
                                        $colors = [
                                            'head' => ['bg' => 'bg-blue-100 dark:bg-blue-900/40', 'border' => 'border-blue-500', 'text' => 'text-blue-800 dark:text-blue-300'],
                                            'peer' => ['bg' => 'bg-purple-100 dark:bg-purple-900/40', 'border' => 'border-purple-500', 'text' => 'text-purple-800 dark:text-purple-300'],
                                            'self' => ['bg' => 'bg-green-100 dark:bg-green-900/40', 'border' => 'border-green-500', 'text' => 'text-green-800 dark:text-green-300'],
                                        ];
                                    @endphp

                                    <li
                                        class="p-5 border-l-4 {{ $colors[$key]['border'] }} rounded-xl {{ $colors[$key]['bg'] }} transition duration-200 hover:shadow-md hover:scale-[1.02]">
                                        <div class="flex justify-between items-center mb-3">
                                            <h3 class="text-xl font-semibold {{ $colors[$key]['text'] }}">
                                                {{ $title }}
                                            </h3>
                                            <span
                                                class="text-sm bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 px-3 py-1 rounded-full">
                                                Avg: {{ $recommendations[$key]['average_rating'] }}
                                            </span>
                                        </div>

                                        @if(!empty($recommendations[$key]['strengths']))
                                            <p class="mb-1 text-sm text-gray-700 dark:text-gray-300">
                                                <strong>💪 Strengths:</strong>
                                                {{ implode(', ', $recommendations[$key]['strengths']) }}
                                            </p>
                                        @endif

                                        @if(!empty($recommendations[$key]['priority_issues']))
                                            <p class="mb-1 text-sm text-gray-700 dark:text-gray-300">
                                                <strong>⚠️ Priority Issues:</strong>
                                                {{ implode(', ', $recommendations[$key]['priority_issues']) }}
                                            </p>
                                        @endif

                                        <ul
                                            class="list-disc list-inside text-sm text-gray-700 dark:text-gray-300 mt-2 space-y-1">
                                            @foreach ($recommendations[$key]['recommendations'] as $rec)
                                                <li>{{ $rec }}</li>
                                            @endforeach
                                        </ul>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </section>

                    {{-- Optional: Custom scrollbar styling --}}
                    <style>
                        .custom-scrollbar::-webkit-scrollbar {
                            width: 8px;
                        }

                        .custom-scrollbar::-webkit-scrollbar-thumb {
                            background-color: #9ca3af;
                            border-radius: 10px;
                        }

                        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
                            background-color: #6b7280;
                        }
                    </style>
                @endif

                @if(auth()->user()->role === 'Super Admin' || auth()->user()->role === 'Admin' || auth()->user()->role === 'Secretary' || auth()->user()->role === 'Supervisor')
                    <div class="mt-9">
                        <div class="col-span-1 grid grid-cols-2 gap-1 m-4">
                            <div class="stat-card bg-gradient-to-br from-blue-100 to-blue-200 p-6 rounded-xl">
                                <div class="flex flex-col items-center">
                                    <div class="text-2xl float-center font-semibold  text-black dark:text-black mb-2">Total
                                        Faculty Members</div>
                                    <div class="text-5xl float-center font-extrabold text-blue-900">{{ $facultyCount }}
                                    </div>
                                </div>
                            </div>

                            {{-- Faculty Admin Card --}}
                            <div class="stat-card bg-gradient-to-br from-red-100 to-red-200 p-6 rounded-xl ">
                                <div class="flex flex-col items-center">
                                    <div class="text-2xl float-center font-semibold  text-black dark:text-black mb-2">Total
                                        Faculty Admin</div>
                                    <div class="text-5xl float-center font-extrabold text-red-800">{{ $adminCount }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div><br>


            @if(auth()->user()->role === 'Faculty')
                <!-- Time Table Schedule Faculty -->

                @php
                    $user = auth()->user();
                    $dayColors = [
                        'Monday' => '#FFD700',
                        'Tuesday' => '#ADD8E6',
                        'Wednesday' => '#90EE90',
                        'Thursday' => '#FFB6C1',
                        'Friday' => '#FFA07A',
                        'Saturday' => '#D8BFD8',
                    ];
                    $timeSlots = [
                        '06:00 AM - 07:55 AM',
                        '08:00 AM - 09:55 AM',
                        '10:00 AM - 11:55 AM',
                        '01:00 PM - 02:55 PM',
                        '03:00 PM - 04:55 PM',
                        '05:00 PM - 06:55 PM',
                        '07:00 PM - 08:55 PM',
                    ];
                    $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                @endphp
                <div class="container">
                    <h2 class="text-lg font-semibold text-lg text-black dark:text-white mb-4">Weekly Schedule for
                        {{ $user->name }}</h2>
                    <table class="table-auto w-full border-collapse bg-white dark:bg-gray-800">
                        <thead>
                            <tr class="text-black dark:text-white">
                                <th class="border p-2 text-black dark:text-white"></th>
                                @foreach($days as $day)
                                    <th class="border p-2 text-black dark:text-white">{{ $day }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($timeSlots as $slot)
                                <tr>
                                    <td class="border p-2">{{ $slot }}</td>
                                    @foreach($days as $day)
                                        <td class="border p-2">
                                            @php
                                                $startEnd = explode(' - ', $slot);
                                                $startTime = \Carbon\Carbon::createFromFormat('h:i A', $startEnd[0]);
                                                $endTime = \Carbon\Carbon::createFromFormat('h:i A', $startEnd[1]);
                                                $slotSchedules = $schedules->filter(function ($s) use ($user, $day, $startTime, $endTime) {
                                                    return $s->user_id == $user->id &&
                                                        $s->Day == $day &&
                                                        \Carbon\Carbon::createFromFormat('H:i:s', $s->Start_time)->between($startTime, $endTime);
                                                });
                                            @endphp
                                            @foreach($slotSchedules as $sched)
                                                @php
                                                    $backgroundColor = $dayColors[$sched->Day] ?? '#FFFF00';
                                                @endphp
                                                <div class="slot"
                                                    style="background-color: {{ $backgroundColor }}; color: black; padding: 5px; margin-bottom: 4px; border-radius: 4px;">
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
        </div>
    </div>
    <script>
        // Activity Log Line Graph
        @if(auth()->user()->role === 'Super Admin' || auth()->user()->role === 'Admin' || auth()->user()->role === 'Secretary' || auth()->user()->role === 'Supervisor')
            document.addEventListener('DOMContentLoaded', function () {
                const activityDates = @json($activityDates ?? []);
                const activityCounts = @json($activityCounts ?? []);
                const ctxLine = document.getElementById('activityLogLineChart');
                if (ctxLine && activityDates.length > 0 && activityCounts.length > 0) {
                    new Chart(ctxLine.getContext('2d'), {
                        type: 'line',
                        data: {
                            labels: activityDates,
                            datasets: [{
                                label: 'System Logs per Day',
                                data: activityCounts,
                                borderColor: 'rgba(54, 162, 235, 1)',
                                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                                fill: true,
                                tension: 0.2,
                                pointRadius: 4,
                                pointBackgroundColor: 'rgba(54, 162, 235, 1)'
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: { display: true }
                            },
                            scales: {
                                x: { title: { display: true, text: 'Date' } },
                                y: { title: { display: true, text: 'Logs Count' }, beginAtZero: true }
                            }
                        }
                    });
                }
            });
        @endif
        document.addEventListener('DOMContentLoaded', function () {
            // Department Chart
            const deptLabels = ["BSIT Information Management", "BSIT Information Security", "BSIT Network Administrator"];
            const deptColors = ["blue", "red", "green"];
            const deptData = [{{ $IM }}, {{ $IS }}, {{ $NA }}];
            const deptChartCanvas = document.getElementById("deptChart");
            if (deptChartCanvas) {
                new Chart(deptChartCanvas.getContext('2d'), {
                    type: "pie",
                    data: {
                        labels: deptLabels,
                        datasets: [{
                            backgroundColor: deptColors,
                            data: deptData
                        }]
                    },
                    options: {
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        title: { display: true, text: "Teacher in every Major" }
                    }
                });
                const deptChartLabels = document.getElementById('deptChartLabels');
                if (deptChartLabels) {
                    deptChartLabels.innerHTML = deptLabels.map((label, i) => `<li class="mb-2 flex items-center"><span style="display:inline-block;width:16px;height:16px;background:${deptColors[i]};border-radius:3px;margin-right:8px;"></span>${label}</li>`).join('');
                }
            }
        });
    </script>


    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            @if (session('Welcome') || session('error'))
                const isDark = document.documentElement.classList.contains('dark');
                const title = `{{ session('success') ? "Success!" : "Error!" }}`;
                const message = `{{ session('success') ?? session('error') }}`;
                const icon = `{{ session('success') ? "success" : "error" }}`;

                Swal.fire({
                    title: title,
                    text: message,
                    icon: icon,
                    confirmButtonText: 'OK',
                    timer: 3000,
                    timerProgressBar: true,
                    background: isDark ? '#1f2937' : '#ffffff',    // dark:bg-gray-800 or light white
                    color: isDark ? '#e5e7eb' : '#111827',           // in dark, lighter text; in light, darker text
                    customClass: {
                        confirmButton: isDark
                            ? 'bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded'
                            : 'bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded'
                        // you could also have separate light/dark button classes if desired
                    }
                });
            @endif
    });
    </script>



    {{-- Chart.js CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Head to Teacher - Doughnut
        new Chart(document.getElementById('avgRatingChart').getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Rating', 'Remaining'],
                datasets: [{
                    data: [{{ $averageHead }}, {{ 10 - $averageHead }}],
                    backgroundColor: ['#16a34a', '#e5e7eb'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                cutout: '75%',
                plugins: { legend: { display: false }, tooltip: { enabled: false } }
            }
        });

        // Self Evaluation - Line Chart (Sparkline style)
        new Chart(document.getElementById('selfEvalChart').getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Rating', 'Remaining'],
                datasets: [{
                    data: [{{ $averageSelf }}, {{ 10 - $averageSelf }}],
                    backgroundColor: ['#0a41d6ff', '#e5e7eb'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                cutout: '75%',
                plugins: { legend: { display: false }, tooltip: { enabled: false } }
            }
        });

        // Peer to Peer - Doughnut (progress ring din)
        new Chart(document.getElementById('peerEvalChart').getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Rating', 'Remaining'],
                datasets: [{
                    data: [{{ $averagePeer }}, {{ 10 - $averagePeer }}],
                    backgroundColor: ['#9333ea', '#e5e7eb'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                cutout: '75%',
                plugins: { legend: { display: false }, tooltip: { enabled: false } }
            }
        });

        @if(auth()->user()->role === 'Super Admin' || auth()->user()->role === 'Admin' || auth()->user()->role === 'Secretary' || auth()->user()->role === 'Supervisor')
            document.addEventListener('DOMContentLoaded', function () {
                const activityDates = @json($activityDates ?? []);
                const activityCounts = @json($activityCounts ?? []);
                const ctxLine = document.getElementById('activityLogLineChart');
                if (ctxLine && activityDates.length > 0 && activityCounts.length > 0) {
                    new Chart(ctxLine.getContext('2d'), {
                        type: 'line',
                        data: {
                            labels: activityDates,
                            datasets: [{
                                label: 'Activity Logs per Day',
                                data: activityCounts,
                                borderColor: 'rgba(54, 162, 235, 1)',
                                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                                fill: true,
                                tension: 0.2,
                                pointRadius: 4,
                                pointBackgroundColor: 'rgba(54, 162, 235, 1)'
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: { display: true },
                                title: { display: true, text: 'Number of Activity Logs Per Day' }
                            },
                            scales: {
                                x: { title: { display: true, text: 'Date' } },
                                y: { title: { display: true, text: 'Logs Count' }, beginAtZero: true }
                            }
                        }
                    });
                }
            });
        @endif
    </script>
</x-admin-layout>