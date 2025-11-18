<x-admin-layout>
    <div class="max-w-7xl mx-auto px-6 py-10" x-data="{ showDropdown: false }">

        <div class="bg-white shadow rounded-lg overflow-x-auto">
            <table class="min-w-full border border-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Student Number</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Name</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Email</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Program</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Section</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Year Level</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($students ?? [] as $student)
                        <tr>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $student['student_number'] ?? 'N/A' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $student['name'] ?? 'N/A' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $student['email'] ?? 'N/A' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $student['program'] ?? 'N/A' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $student['section'] ?? 'N/A' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $student['year_level'] ?? 'N/A' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                No student records available.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</x-admin-layout>