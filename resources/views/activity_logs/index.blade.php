<x-admin-layout>
<style>
    .container {
        max-width: 98%;
        margin: 2 auto;
        border-radius: 2px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        padding: 20px;
    }
</style>
<div class="container m-5 bg-white dark:bg-gray-800 rounded-lg shadow">
    <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <h1 class="text-2xl font-bold mb-4 text-black dark:text-white">Activity Logs</h1>

        <!-- Filters -->
        <form method="GET" action="{{ route('activity.logs') }}" class="flex items-center gap-4 mb-6">
            <input type="text" name="search" placeholder="Search..." value="{{ request('search') }}"
                class="border rounded px-3 py-2 w-64 bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white">
            <input type="date" name="date" value="{{ request('date') }}"
                class="border rounded px-3 py-2 bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white">
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Filter</button>

            @if(request('search') || request('date'))
                <a href="{{ route('activity.logs') }}" class="bg-gray-300 px-4 py-2 rounded">Reset</a>
            @endif
        </form>

        <div class="overflow-x-auto bg-white shadow rounded-lg">
            <table class="min-w-full border border-gray-200">
                <thead class="bg-white bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white">
                    <tr>
                        <th class="px-4 py-2 text-left text-sm font-semibold border text-black dark:text-white">User</th>
                        <th class="px-4 py-2 text-left text-sm font-semibold border text-black dark:text-white">Action</th>
                        <th class="px-4 py-2 text-left text-sm font-semibold border text-black dark:text-white">IP</th>
                        <th class="px-4 py-2 text-left text-sm font-semibold border text-black dark:text-white">Browser</th>
                        <th class="px-4 py-2 text-left text-sm font-semibold border text-black dark:text-white">Details</th>
                        <th class="px-4 py-2 text-left text-sm font-semibold border text-black dark:text-white">Date & Time</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white">
                    @forelse ($activities as $activity)
                        <tr>
                            {{-- Causer --}}
                            <td class="px-4 py-2 text-sm text-gray-800 border text-black dark:text-white">
                                {{ $activity->causer?->employeeID ?? ' ' }}  - {{ $activity->causer?->name ?? 'System' }}
                            </td>

                            {{-- Description --}}
                            <td class="px-4 py-2 text-sm text-gray-800 border text-black dark:text-white">
                                {{ $activity->description }}
                            </td>

                            {{-- IP Address (blurred by default, clear on hover) --}}
                            <td class="px-4 py-2 text-sm text-gray-800 border blur-sm hover:blur-none transition text-black dark:text-white">
                                {{ $activity->properties['ip'] ?? '-' }}
                            </td>

                            {{-- Browser (blurred) --}}
                            <td class="px-4 py-2 text-sm text-gray-800 border blur-sm hover:blur-none transition text-black dark:text-white"
                                title="{{ $activity->properties['user_agent'] ?? '-' }}">
                                {{ $activity->properties['browser'] ?? '-' }}
                            </td>

                            {{-- Changed Values --}}
                            <td class="px-4 py-2 text-sm text-gray-800 border text-black dark:text-white">
                                @if(isset($activity->properties['old']) && isset($activity->properties['new']))
                                    <ul class="text-black dark:text-white">
                                        @foreach ($activity->properties['new'] as $field => $newValue)
                                            @if(($activity->properties['old'][$field] ?? null) != $newValue)
                                                <li class="text-black dark:text-white">
                                                    <strong>{{ ucfirst($field) }}</strong>:
                                                    "{{ $activity->properties['old'][$field] ?? '-' }}"
                                                    → "{{ $newValue }}"
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul>
                                @else
                                    @php
                                        $props = $activity->properties->toArray();
                                        unset($props['ip'], $props['user_agent'], $props['browser']);
                                    @endphp
                                    @if(!empty($props))
                                        <ul class="list-disc list-inside text-black dark:text-white">
                                            @foreach ($props as $key => $value)
                                                <li class="text-black dark:text-white">
                                                    <strong>{{ ucwords(str_replace('_', ' ', $key)) }}:</strong>
                                                    {{ is_array($value) ? json_encode($value) : $value }}
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        -
                                    @endif
                                @endif
                            </td>

                            {{-- Date with AM/PM --}}
                            <td class="px-4 py-2 text-sm border text-black dark:text-white">
                                <div class="flex flex-col">
                                    <span class="font-medium">{{ $activity->created_at->format('M d, Y') }}</span>
                                    <span class="text-xs text-gray-600 dark:text-gray-400">{{ $activity->created_at->format('h:i:s A') }}</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-black dark:text-white">No activity logs found.</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
        <div class="mt-4 bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white">
            {{ $activities->links('vendor.pagination.tailwind') }}
        </div>
    </div>
</div>
</x-admin-layout>