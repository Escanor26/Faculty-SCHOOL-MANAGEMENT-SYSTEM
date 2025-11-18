<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl bg-gradient-to-r from-blue-500 to-indigo-600 bg-clip-text text-transparent">
            ✍️ Self Evaluation
        </h2>
    </x-slot>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

 <div class="py-10 max-w-9xl mx-auto px-6">        
    <form action="{{ route('selfevaluation.store') }}" method="POST" 
              class="backdrop-blur-lg shadow-xl p-8 space-y-8 text-black dark:text-white bg-white dark:bg-gray-800 rounded-lg shadow">
            @csrf

            {{-- Faculty Info --}}
            <div>
                <label class="block font-semibold mb-1 text-black dark:text-white">Faculty Name</label>
                <input type="text" value="{{ auth()->user()->name }}" 
                    class="w-full border rounded-xl p-3 shadow-inner cursor-not-allowed input Feild   dark:bg-gray-800 rounded-lg shadow text-black dark:text-white" disabled>
                <input type="hidden" name="evaluatee_id" value="{{ auth()->id() }}">
            </div>

            {{-- SweetAlert Messages --}}
           @if(session('success') || session('error'))
              <script>
                  document.addEventListener("DOMContentLoaded", function () {
                      Swal.fire({
                          title: @json(session('success') ? '✅ Success!' : '❌ Error!'),
                          text: @json(session('success') ?? session('error')),
                          icon: @json(session('success') ? 'success' : 'error'),
                          confirmButtonText: 'OK',
                          timer: 2500,
                          timerProgressBar: true,
                      });
                  });
              </script>
          @endif

          <!-- Grouped Questions Table -->
          <div class="max-h-[60vh] overflow-y-auto overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800">
            <table class="min-w-full border-collapse">
              <thead class="text-sm">
              <tr>
                <th class="sticky top-0 z-10 p-4 text-left w-2/3 font-semibold bg-gradient-to-r from-green-500 to-emerald-600 dark:from-green-700 dark:to-emerald-800 text-white">10-9  (Outstanding) / 8-7 (Very Satisfactory) / 6-5 (Satisfactory) / 4-3 (Fair) / 2-1 (Needs Improvement)</th>
                <th class="sticky top-0 z-10 p-4 text-center font-semibold bg-gradient-to-r from-green-500 to-emerald-600 dark:from-green-700 dark:to-emerald-800 text-white">Rating</th>
              </tr>
            </thead>
            <tbody class="text-sm text-gray-700">
              @foreach($sections as $sectionName => $sectionQuestions)
                <!-- Section Header -->
                <tr class="text-black dark:text-white">
                  <td colspan="2" class="font-bold px-4 py-3 border-b border-purple-300 text-base tracking-wide">
                    {{ str_replace(['(40%)', '(15%)', '(10%)', '(Max 1 pt)'], '', $sectionName) }}
                    <span class="text-sm font-medium text-black dark:text-white">({{ $sectionWeights[$sectionName] * 100 }}%)</span>
                  </td>
                </tr>
                  @php
                    $numQuestions = count($sectionQuestions);
                  @endphp

                  <!-- Questions -->
                  @foreach($sectionQuestions as $question)
                    <tr class="text-black dark:text-white">
                      <td class="border-t px-4 py-3">{{ $loop->iteration }}. {{ $question->text }}</td>
                      <td class="border-t px-4 py-3 text-center">
                         <input type="number" 
                       name="responses[{{ $question->id }}]" 
                       min="0.01"  max="10"  step="0.01" 
                       required class=" dark:bg-gray-800 rounded-lg shadow text-black dark:text-white">
                      </td>
                    </tr>
                  @endforeach
                @endforeach
              </tbody>
            </table>
          </div>

            <script>
              function calculateTotals() {
                @foreach($sections as $sectionName => $sectionQuestions)
                  let total{{ Str::slug($sectionName) }} = 0;
                  let count{{ Str::slug($sectionName) }} = {{ count($sectionQuestions) }}; 
                  
                  @foreach($sectionQuestions as $question)
                    let val = parseInt(document.querySelector('input[name="responses[{{ $question->id }}]"]').value) || 0;
                    total{{ Str::slug($sectionName) }} += val;
                  @endforeach
                @endforeach
              }

              document.querySelectorAll('input[type="number"]').forEach(input => {
                input.addEventListener('input', calculateTotals);
              });

              // Initialize totals on page load
              calculateTotals();
            </script>

<br>
        {{-- Comments --}}
            <div class="mb-6 mt-6">
                <label class="block font-semibold mb-2 text-black dark:text-white">💬 General Comments:</label>
                <textarea name="comments" 
                          class="w-full   text-black rounded-xl p-3 focus:ring-2 focus:ring-blue-400 transition  dark:bg-gray-800 rounded-lg shadow text-black dark:text-white"
                          rows="3"></textarea>
            </div>

            {{-- Strengths & Suggestions --}}
            <div class="grid sm:grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block font-semibold mb-2 text-green-700">💡 Strengths:</label>
                    <textarea name="strengths" 
                              class="w-full   text-black rounded-xl p-3 h-24 focus:ring-2 focus:ring-green-400 transition  dark:bg-gray-800 rounded-lg shadow text-black dark:text-white"></textarea>
                </div>
                <div>
                    <label class="block font-semibold mb-2 text-yellow-700">⚡ Suggestions for Improvement:</label>
                    <textarea name="suggestions" 
                              class="w-full   text-black rounded-xl p-3 h-24 focus:ring-2 focus:ring-yellow-400 transition  dark:bg-gray-800 rounded-lg shadow text-black dark:text-white"></textarea>
                </div>
            </div>

            {{-- Observation Date & Signature --}}
            <div class="grid sm:grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block font-semibold mb-2 text-black dark:text-white">📅 Date of Observation:</label>
                    <input type="text" 
                           name="observation_date"
                           class="w-full rounded-xl p-3  text-gray-600 cursor-not-allowed  dark:bg-gray-800 rounded-lg shadow text-black dark:text-white" 
                           value="{{ \Carbon\Carbon::now()->format('F d, Y') }}" readonly>
                </div>
                <div>
                    <label class="block font-semibold mb-2 text-black dark:text-white">✍️ Signature of Faculty Member:</label>
                    <input type="text" name="faculty_signature" 
                           class="w-full   text-black rounded-xl p-3 focus:ring-2 focus:ring-indigo-400 transition  dark:bg-gray-800 rounded-lg shadow text-black dark:text-white">
                </div>
            </div>

            {{-- Hidden Evaluator --}}
            <input type="hidden" name="evaluator_id" value="{{ auth()->id() }}">

            {{-- Submit --}}
            <div class="text-right">
                <button type="submit"
                    class="px-8 py-3 rounded-2xl font-semibold text-white text-lg
                           bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500
                           shadow-lg hover:shadow-2xl
                           transform hover:-translate-y-1 transition-all duration-300 ease-in-out">
                    🚀 Submit Evaluation
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>