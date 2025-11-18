<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
          Peer to Peer Evaluation Results Dashboard
        </h2>
    </x-slot>

    <div class="py-10 max-w-9xl mx-auto space-y-6 mr-7 ml-7">

        {{-- 🔹 Summary Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-white dark:bg-gray-800  shadow rounded-lg p-4 text-center">
                <p class="text-sm text-black dark:text-white">Total Responses</p>
                <p class="text-2xl font-bold">{{ $totalResponses }}</p>
            </div>
            <div class="bg-white dark:bg-gray-800  shadow rounded-lg p-4 text-center">
                <p class="text-sm text-black dark:text-white">Final Score</p>
                <p class="text-2xl font-bold">{{ number_format($finalScore, 2) }}</p>
            </div>
            <div class="bg-white dark:bg-gray-800  shadow rounded-lg p-4 text-center">
                <p class="text-sm text-black dark:text-white">Descriptive Rating</p>
                <p class="text-2xl font-bold text-blue-600">{{ $descriptive }}</p>
            </div>
            <div class="bg-white dark:bg-gray-800  shadow rounded-lg p-4 text-center">
                <p class="text-sm text-black dark:text-white">Plus Factor (Max 1 pt)</p>
                <p class="text-2xl font-bold">{{ number_format($plusSum, 2) }}</p>
            </div>
        </div>

        {{-- 🔹 Section Breakdown Table --}}
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-4 overflow-x-auto">
            <h3 class="text-lg font-semibold mb-4 text-black dark:text-white">Section Breakdown and Computation</h3>
            <table class="min-w-full border border-gray-200 text-sm">
                <thead class="text-black dark:text-white bg-white dark:bg-gray-800">
                    <tr>
                        <th class="border px-4 py-2 text-left">Section</th>
                        <th class="border px-4 py-2 text-center">Formula</th>
                        <th class="border px-4 py-2 text-center">Average (S / Items)</th>
                        <th class="border px-4 py-2 text-center">Weight</th>
                        <th class="border px-4 py-2 text-center">Weighted Score</th>
                    </tr>
                </thead>
                <tbody class=" text-black dark:text-white bg-white dark:bg-gray-800">
                    @foreach ($sectionResults as $section => $result)
                        <tr class=" text-black dark:text-white bg-white dark:bg-gray-800">
                            <td class="border px-4 py-2 font-medium">{{ $section }}</td>
                            <td class="border px-4 py-2 text-center text-gray-600">
                                (S/{{ $result['itemCount'] }} × {{ $result['weight'] }})
                            </td>
                            <td class="border px-4 py-2 text-center">{{ number_format($result['average'], 2) }}</td>
                            <td class="border px-4 py-2 text-center">{{ $result['weight'] }}</td>
                            <td class="border px-4 py-2 text-center font-semibold">
                                {{ number_format($result['weighted'], 3) }}
                            </td>
                        </tr>
                    @endforeach
                    <tr class=" text-black dark:text-white bg-white dark:bg-gray-800">
                        <td colspan="4" class="border px-4 py-2 text-right">Final Total:</td>
                        <td class="border px-4 py-2 text-center text-blue-600">{{ number_format($finalScore, 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- 🔹 Charts --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-4">
                <h3 class="text-lg font-semibold mb-2">Average Rating per Section</h3>
                <canvas id="barChart"></canvas>
            </div>
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-4">
                <h3 class="text-lg font-semibold mb-2">Weighted Score Distribution</h3>
                <canvas id="pieChart"></canvas>
            </div>
        </div>

        {{-- 🔹 Individual Evaluations --}}
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-4 overflow-x-auto">
            <h3 class="text-lg font-semibold mb-4">Individual Responses</h3>
            <table class="min-w-full border border-gray-200 text-sm">
                <thead class="bg-white dark:bg-gray-800">
                    <tr>
                        <th class="border px-4 py-2">Evaluator</th>
                        <th class="border px-4 py-2">Date</th>
                        <th class="border px-4 py-2">Comments</th>
                        <th class="border px-4 py-2">Strengths</th>
                        <th class="border px-4 py-2">Suggestions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($evaluations as $evaluation)
                        <tr>
                            <td class="border px-4 py-2">{{ $evaluation->evaluator_name ?? 'N/A' }}</td>
                            <td class="border px-4 py-2">{{ $evaluation->formatted_observation_date ?? '—' }}</td>
                            <td class="border px-4 py-2">{{ $evaluation->comments ?? '—' }}</td>
                            <td class="border px-4 py-2">{{ $evaluation->strengths ?? '—' }}</td>
                            <td class="border px-4 py-2">{{ $evaluation->suggestions ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="border px-4 py-3 text-center text-gray-500">No evaluations found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    {{-- 🔹 Chart.js Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const barCtx = document.getElementById('barChart').getContext('2d');
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode(array_keys($sectionResults)) !!},
                datasets: [{
                    label: 'Average (S / Items)',
                    data: {!! json_encode(array_column($sectionResults, 'average')) !!},
                    backgroundColor: 'rgba(37, 99, 235, 0.6)',
                    borderRadius: 6
                }]
            },
            options: { responsive: true, scales: { y: { beginAtZero: true, max: 10 } } }
        });

        const pieCtx = document.getElementById('pieChart').getContext('2d');
        new Chart(pieCtx, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode(array_keys($sectionResults)) !!},
                datasets: [{
                    data: {!! json_encode(array_column($sectionResults, 'weighted')) !!},
                    backgroundColor: [
                        '#3B82F6', '#10B981', '#F59E0B', '#8B5CF6', '#EF4444', '#14B8A6', '#EAB308'
                    ]
                }]
            },
            options: { responsive: true }
        });
    </script>
</x-admin-layout>
