<x-admin-layout>
    <div class="w-full pt-6 px-4">
        <h2 class="text-2xl font-bold mb-4">Faculty Evaluations</h2>

        <div class="overflow-x-auto bg-white shadow-xl rounded-3xl p-6">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left">Employee ID</th>
                        <th class="px-6 py-3 text-left">Student Name</th>
                        <th class="px-6 py-3 text-left">Rating</th>
                        <th class="px-6 py-3 text-left">Feedback</th>
                        <th class="px-6 py-3 text-left">Date</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($evaluations as $eval)
                        <tr>
                            <td class="px-6 py-4">{{ $eval['employeeID'] ?? 'N/A' }}</td>
                            <td class="px-6 py-4">{{ $eval['student']['name'] ?? 'N/A' }}</td>
                            <td class="px-6 py-4">{{ $eval['rating'] ?? 'N/A' }}</td>
                            <td class="px-6 py-4">{{ $eval['feedback'] ?? '-' }}</td>
                            <td class="px-6 py-4">{{ $eval['created_at'] ?? 'N/A' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-400">No evaluations found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
