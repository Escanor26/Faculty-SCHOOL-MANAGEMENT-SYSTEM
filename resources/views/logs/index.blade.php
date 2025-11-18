<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                📜 {{ __('Application Logs') }}
            </h2>
            <a href="{{ url('/storage/logs') }}" target="_blank" 
               class="text-sm bg-gray-800 text-white px-3 py-1.5 rounded-md shadow hover:bg-gray-700 transition">
                Download Logs
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="w-full px-2 sm:px-4">
            <div class="overflow-hidden bg-white dark:bg-gray-800 rounded-lg shadow">

                <!-- Toolbar -->
                <div class="flex items-center justify-between px-6 py-3 bg-white dark:bg-gray-800 rounded-lg shadow">
                    <h3 class="text-lg font-medium text-black dark:text-gray-200">Log Viewer</h3>
                    <button 
                        onclick="document.getElementById('logFrame').contentWindow.location.reload()" 
                        class="flex items-center gap-1 text-sm text-gray-600 hover:text-gray-800 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" 
                             viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" 
                                  stroke-width="2" d="M4 4v5h.582m15.356-2.382A9 9 0 
                                  116.582 9H4" />
                        </svg>
                        Refresh
                    </button>
                </div>

                <!-- Log Frame -->
                <div class="p-2 sm:p-4">
                    <iframe 
                        id="logFrame"
                        src="{{ url('/log-viewer') }}" 
                        class="w-full h-[76vh] border-0 bg-gray-50 rounded-lg shadow-inner">
                    </iframe>
                </div>

            </div>
        </div>
    </div>
</x-admin-layout>
