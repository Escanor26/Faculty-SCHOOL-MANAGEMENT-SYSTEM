<x-admin-layout>
    <div class="w-full pt-6 px-4">

        <!-- Page Container -->
        <div class="w-full bg-white shadow-xl rounded-3xl p-6 bg-white dark:bg-gray-800 rounded-lg shadow">

            <!-- Page Header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8">
                <h2 class="text-2xl font-bold mb-4 sm:mb-0 text-black dark:text-white">Resigned Faculty Member</h2>
                <a href="{{ route('faculty') }}" 
                   class="bg-blue-600 text-white px-3 py-1 mt-3 rounded hover:bg-blue-700 transition-opacity duration-300">
                    ← Back to Active Faculty
                </a>
            </div>

            <!-- Table Container -->
            <div class="overflow-x-auto bg-white dark:bg-gray-800 rounded-lg shadow">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-white dark:bg-gray-800 rounded-lg shadow">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm text-black dark:text-white">Employee ID</th>
                            <th class="px-6 py-3 text-left text-sm text-black dark:text-white">Name</th>
                            <th class="px-6 py-3 text-left text-sm text-black dark:text-white">Email</th>
                            <th class="px-6 py-3 text-left text-sm text-black dark:text-white">Department</th>
                            <th class="px-6 py-3 text-left text-sm text-black dark:text-white">Status</th>
                            <th class="px-6 py-3 text-center text-sm text-black dark:text-white"></th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 rounded-lg shadow divide-y divide-gray-200">
                        @forelse($Teacher as $user)
                            <tr>
                                <td class="px-6 py-4 text-sm text-black dark:text-white font-medium">{{ $user->employeeID ?? 'N/A' }}</td>
                                <td class="px-6 py-4 text-sm text-black dark:text-white">{{ $user->name }}</td>
                                <td class="px-6 py-4 text-sm text-black dark:text-white">{{ $user->email }}</td>
                                <td class="px-6 py-4 text-sm text-black dark:text-white">{{ $user->department ?? 'N/A' }}</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                                        {{ $user->status === 'Archived' ? 'bg-red-200 text-red-800' : 'bg-red-200 text-red-800' }}">
                                        {{ $user->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center flex justify-center gap-2">
                                    <form action="{{ route('faculty.restore', $user->id) }}" method="POST" class="restore-form">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="flex items-center bg-green-500 text-white px-4 py-1 rounded-lg shadow hover:bg-green-600 transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h4l3 8 4-16 3 8h4" />
                                            </svg>
                                            Reassign
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-sm text-black dark:text-white">
                                    No archived faculty found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $Teacher->links() }}
            </div>

        </div> 
    </div>

    {{-- SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.querySelectorAll('.restore-form').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                const isDark = document.documentElement.classList.contains('dark');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "Do you want to Reassign this faculty member?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, Reassign',
                    cancelButtonText: 'Cancel',
                    theme: 'auto',
                    background: isDark ? '#1f2937' : '#f3f4f6',
                    color: isDark ? '#e5e7eb' : '#000000',
                    customClass: {
                        popup: 'rounded-lg shadow-lg',
                        confirmButton: 'bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600',
                        cancelButton: 'bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
</x-admin-layout>
