<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      x-data="{ open: true, darkMode: localStorage.getItem('dark') === 'true' }"
      x-bind:class="darkMode ? 'dark' : ''">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
  <!-- Ionicons (required for <ion-icon> custom elements) -->
  <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
  <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

    <style>
        .containerone {
            justify-content: center;
            align-items: center;
            margin-right: 45%;
            height: 8vh;
            padding: 10px;
        }
        .clock {
            color: white;
            padding: 10px;
        }
        #Date {
            font-size: 10px;
            text-align: center;
            margin-bottom: 5px;
        }
        .clock ul {
            list-style: none;
            display: flex;
            font-size: 15px;
            gap: 8px;
            justify-content: center;
        }
    </style>
</head>
<body class="font-sans antialiased bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100">
<div class="relative min-h-screen flex">

    <!-- Sidebar -->
    <aside :class="open ? 'w-64' : 'w-0 md:w-0'"
           class="bg-blue-800 dark:bg-gray-800 text-blue-100 dark:text-gray-200 transform transition-all duration-300 ease-in-out shadow-lg relative overflow-hidden">

        <!-- Sidebar Content -->
        <div x-show="open" x-transition.opacity.delay.200ms class="absolute top-0 left-0 w-64 px-2 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <a href="#">
                        <x-application-logo class="block h-9 w-auto fill-current text-blue-100 dark:text-gray-200"/>
                    </a>
                    <span class="text-2xl font-extrabold">{{ Auth::user()->role }}</span>
                </div>
                
                <!-- Close Button -->
                <button @click="open = false" class="p-2 rounded-md text-blue-100 hover:bg-blue-700 dark:hover:bg-gray-700 focus:outline-none">
                    ✖
                </button>
            </div>  
            <span class="text-sm font-extrabold">Faculty Management System</span>

            <!-- Nav Links (your role-based navigation stays the same) -->
<nav class="mt-6">
          @if(auth()->user()->role === 'Super Admin')
            <x-side-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">
              <ion-icon name="home-outline"></ion-icon> Dashboard
            </x-side-nav-link>
            <x-side-nav-link href="{{ route('announcement') }}" :active="request()->routeIs('announcement')">
              <ion-icon name="newspaper-outline"></ion-icon> Announcement
            </x-side-nav-link>
            <x-side-nav-link href="{{ route('faculty') }}" :active="request()->routeIs('faculty')">
              <ion-icon name="person-outline"></ion-icon> Faculty List
            </x-side-nav-link>
            <x-side-nav-link href="{{ route('schedule') }}" :active="request()->routeIs('schedule')">
              <ion-icon name="calendar-outline"></ion-icon> Schedule List
            </x-side-nav-link>
            <x-side-nav-link href="{{ route('logs.index') }}" :active="request()->routeIs('logs.index')">
              <ion-icon name="document-text-outline"></ion-icon> Logs List
            </x-side-nav-link>
            <x-side-nav-link href="{{ route('faculty.archived') }}" :active="request()->routeIs('faculty.archived')">
              <ion-icon name="archive-outline"></ion-icon> Resigned Faculty
            </x-side-nav-link>
            <x-side-nav-link href="{{ route('activity.logs') }}" :active="request()->routeIs('activity.logs')">
              <ion-icon name="folder-outline"></ion-icon> Activity Logs
            </x-side-nav-link>
          @endif
          @if(auth()->user()->role === 'Admin')
            <x-side-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">
              <ion-icon name="home-outline"></ion-icon> Dashboard
            </x-side-nav-link>
            <x-side-nav-link href="{{ route('announcement') }}" :active="request()->routeIs('announcement')">
              <ion-icon name="newspaper-outline"></ion-icon> Announcement
            </x-side-nav-link>
            <x-side-nav-link href="{{ route('faculty') }}" :active="request()->routeIs('faculty')">
              <ion-icon name="person-outline"></ion-icon> Faculty List
            </x-side-nav-link>
            <x-side-nav-link href="{{ route('schedule') }}" :active="request()->routeIs('schedule')">
              <ion-icon name="calendar-outline"></ion-icon> Schedule List
            </x-side-nav-link>
            <x-side-nav-link href="{{ route('faculty.archived') }}" :active="request()->routeIs('faculty.archived')">
              <ion-icon name="archive-outline"></ion-icon> Resigned Faculty
            </x-side-nav-link>
            <x-side-nav-link href="{{ route('activity.logs') }}" :active="request()->routeIs('activity.logs')">
              <ion-icon name="folder-outline"></ion-icon> Activity Logs
            </x-side-nav-link>
          @endif
          @if(auth()->user()->role === 'Supervisor')
            <x-side-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">
              <ion-icon name="home-outline"></ion-icon> Dashboard
            </x-side-nav-link>
            <x-side-nav-link href="{{ route('announcement') }}" :active="request()->routeIs('announcement')">
              <ion-icon name="newspaper-outline"></ion-icon> Announcement
            </x-side-nav-link>
            <x-side-nav-link href="{{ route('faculty') }}" :active="request()->routeIs('faculty')">
              <ion-icon name="person-outline"></ion-icon> Faculty List
            </x-side-nav-link>
            <x-side-nav-link href="{{ route('schedule') }}" :active="request()->routeIs('schedule')">
              <ion-icon name="calendar-outline"></ion-icon> Schedule List
            </x-side-nav-link>
            <div x-data="{ open: false }">
              <x-side-nav-link href="{{ route('evaluation') }}" :active="request()->routeIs('evaluation')"
                @click.prevent="open = ! open">
                <ion-icon name="clipboard-outline"></ion-icon> Evaluation
              </x-side-nav-link>
              <div x-show="open" x-transition class="pl-4">
                <x-side-nav-link href="{{ route('headtoteachereval') }}"
                  :active="request()->routeIs('headtoteachereval')">
                  Teacher's Evaluation
                </x-side-nav-link>
              </div>
            </div>
            <div x-data="{ open: false }">
              <x-side-nav-link href="{{ route('evaluation') }}" :active="request()->routeIs('evaluation')"
                @click.prevent="open = ! open">
                <ion-icon name="bar-chart-outline"></ion-icon> Evaluation Results
              </x-side-nav-link>
              <div x-show="open" x-transition class="pl-4">
                <x-side-nav-link href="{{ route('evaluation.headtoteacherresults') }}"
                  :active="request()->routeIs('evaluation.headtoteacherresults')">
                  Teacher's Evaluation Results
                </x-side-nav-link>
              </div>
            </div>
            <x-side-nav-link href="{{ route('faculty.archived') }}" :active="request()->routeIs('faculty.archived')">
              <ion-icon name="skull-outline"></ion-icon> Resigned Faculty
            </x-side-nav-link>
          @endif
          @if(auth()->user()->role === 'Secretary')
            <x-side-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">
              <ion-icon name="home-outline"></ion-icon> Dashboard
            </x-side-nav-link>
            <x-side-nav-link href="{{ route('announcement') }}" :active="request()->routeIs('announcement')">
              <ion-icon name="newspaper-outline"></ion-icon> Announcement
            </x-side-nav-link>
            <x-side-nav-link href="{{ route('faculty') }}" :active="request()->routeIs('faculty')">
              <ion-icon name="person-outline"></ion-icon> Faculty List
            </x-side-nav-link>
            <x-side-nav-link href="{{ route('schedule') }}" :active="request()->routeIs('schedule')">
              <ion-icon name="calendar-outline"></ion-icon> Schedule List
            </x-side-nav-link>
            <x-side-nav-link href="{{ route('faculty.archived') }}" :active="request()->routeIs('faculty.archived')">
              <ion-icon name="archive-outline"></ion-icon> Resigned Faculty
            </x-side-nav-link>
          @endif
          @if(auth()->user()->role === 'Faculty')
            <x-side-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">
              <ion-icon name="home-outline"></ion-icon> Dashboard
            </x-side-nav-link>
            <x-side-nav-link href="{{ route('announcement') }}" :active="request()->routeIs('announcement')">
              <ion-icon name="newspaper-outline"></ion-icon> Announcement
            </x-side-nav-link>
            <x-side-nav-link href="{{ route('schedule') }}" :active="request()->routeIs('schedule')">
              <ion-icon name="calendar-outline"></ion-icon> Schedule List
            </x-side-nav-link>
            <div x-data="{ open: false }">
              <x-side-nav-link @click.prevent="open = ! open">
                <ion-icon name="bar-chart-outline"></ion-icon> Student's Reports
              </x-side-nav-link>
              <div x-show="open" x-transition class="pl-4">
                <x-side-nav-link href="{{ route('masterlist') }}" :active="request()->routeIs('masterlist')">
                  <ion-icon name="document-text-outline"></ion-icon> Student's Masterlist
                </x-side-nav-link>
                <x-side-nav-link href="{{ route('student') }}" :active="request()->routeIs('student')">
                  <ion-icon name="document-text-outline"></ion-icon> Student's Grade
                </x-side-nav-link>
                <x-side-nav-link href="{{ route('attendance') }}" :active="request()->routeIs('attendance')">
                  <ion-icon name="document-text-outline"></ion-icon> Student's Attendance
                </x-side-nav-link>
              </div>
            </div>
            <div x-data="{ open: false }">
              <x-side-nav-link href="{{ route('evaluation') }}" :active="request()->routeIs('evaluation')"
                @click.prevent="open = ! open">
                <ion-icon name="clipboard-outline"></ion-icon> Evaluation
              </x-side-nav-link>
              <div x-show="open" x-transition class="pl-4">
                <x-side-nav-link href="{{ route('evaluation') }}" :active="request()->routeIs('evaluation')">
                  <ion-icon name="people-outline"></ion-icon> Faculty Evaluation
                </x-side-nav-link>
                <x-side-nav-link href="{{ route('selfevaluation') }}" :active="request()->routeIs('selfevaluation')">
                  <ion-icon name="person-outline"></ion-icon> Self Evaluation
                </x-side-nav-link>
              </div>
            </div>
            <div x-data="{ open: false }">
              <x-side-nav-link href="{{ route('evaluation') }}" :active="request()->routeIs('evaluation')"
                @click.prevent="open = ! open">
                <ion-icon name="bar-chart-outline"></ion-icon> Evaluation Results
              </x-side-nav-link>
              <div x-show="open" x-transition class="pl-4">
                <x-side-nav-link href="{{ route('evaluation.headtoteacherresults') }}"
                  :active="request()->routeIs('evaluation.headtoteacherresults')">
                  <ion-icon name="person-outline"></ion-icon> Supervisor Evaluation Results
                </x-side-nav-link>
                <x-side-nav-link href="{{ route('evaluation.results') }}"
                  :active="request()->routeIs('evaluation.results')">
                  <ion-icon name="person-outline"></ion-icon> Faculty Evaluation Results
                </x-side-nav-link>
                <x-side-nav-link href="{{ route('evaluation.selfevaluationresults') }}"
                  :active="request()->routeIs('evaluation.selfevaluationresults')">
                  <ion-icon name="person-outline"></ion-icon> Self Evaluation Results
                </x-side-nav-link>
              </div>
            </div>
          @endif
        </nav>
      </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 transition-all duration-300">
      <nav class="bg-blue-900 dark:bg-gray-800 shadow-lg">
        <div class="mx-auto px-2 sm:px-6 lg:px-8">
          <div class="relative flex items-center justify-between md:justify-end h-16">

            <!-- Sidebar Toggle -->
            <div class="absolute inset-y-0 left-0 flex items-center">
              <button @click="open = !open"
                class="p-2 rounded-md text-blue-100 hover:bg-blue-700 dark:hover:bg-gray-700 focus:outline-none">

              </button>
            </div>

            <!-- Clock -->
            <div class="containerone mb-2 float-right">
              <div class="clock">
                <div id="Date">Loading...</div>
                <ul>
                  <li id="hours">00</li>
                  <li class="point">:</li>
                  <li id="min">00</li>
                  <li class="point">:</li>
                  <li id="sec">00</li>
                  <li class="ampm" id="ampm" style="margin-left: 5px;">AM</li>
                </ul>
              </div>
            </div>

            <!-- Right Section -->
            <div class="absolute inset-y-0 right-0 flex items-center space-x-3">


                        <!-- 🌙 Dark Mode Toggle -->
                        <button @click="darkMode = !darkMode; localStorage.setItem('dark', darkMode)"
                                class="px-3 py-2 rounded bg-blue-700 dark:bg-gray-700 text-gray-900 dark:text-gray-100">
                            <span x-show="!darkMode">🌙</span>
                            <span x-show="darkMode">☀️</span>
                        </button>

                        <!-- User Dropdown -->
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium text-blue-100 hover:bg-blue-700 dark:hover:bg-gray-700 focus:outline-none transition ease-in-out duration-200 p-2 rounded-md">
                                    <img src="{{ Auth::user()->image ? asset('storage/' . Auth::user()->image) : asset('images/default-user.png') }}"
                                         class="h-8 w-8 rounded-full object-cover mr-2"/>
                                    <div>{{ Auth::user()->name }}</div>
                                    <div class="ms-1">▼</div>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <x-dropdown-link :href="route('profile.edit')">
                                    {{ __('Profile') }}
                                </x-dropdown-link>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')"
                                                     onclick="event.preventDefault(); this.closest('form').submit();">
                                        {{ __('Log Out') }}
                                    </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <div>
            {{ $slot }}
        </div>
    </div>
</div>

<script>
    function clock() {
        const monthNames = [
            "January", "February", "March", "April", "May", "June",
            "July", "August", "September", "October", "November", "December"
        ];
        const dayNames = ["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"];

        const today = new Date();
        document.getElementById('Date').innerHTML =
            dayNames[today.getDay()] + " " +
            today.getDate() + ' ' +
            monthNames[today.getMonth()] + ' ' +
            today.getFullYear();

        let h = today.getHours();
        let m = today.getMinutes();
        let s = today.getSeconds();
        let ampm = h >= 12 ? 'PM' : 'AM';

        h = h % 12;
        h = h ? h : 12;
        h = h < 10 ? '0' + h : h;
        m = m < 10 ? '0' + m : m;
        s = s < 10 ? '0' + s : s;

        document.getElementById('hours').innerHTML = h;
        document.getElementById('min').innerHTML = m;
        document.getElementById('sec').innerHTML = s;
        document.getElementById('ampm').innerHTML = ampm;
    }

    setInterval(clock, 1000);
    clock();
</script>
</body>
</html>
