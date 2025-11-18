<x-guest-layout>
    {{-- Status and session messages --}}
    <x-auth-session-status class="mb-4" :status="session('status')" />

    {{-- Verification Form --}}
    <form method="POST" action="{{ route('verify.post') }}">
        @csrf

    <p class="mb-4">
    We sent your code to your email. If you haven't received it,
    click
    <a href="{{ route('verify.resend') }}" class="text-blue-600 underline">
        here
    </a>
    to resend.
</p> 

{{-- Show attempts left if available --}}
@if(session()->has('attempts_left'))
    <p class="mb-4 text-red-600 font-semibold">
        You have {{ session('attempts_left') }} {{ Str::plural('attempt', session('attempts_left')) }} left to correct your verification code.
    </p>
@endif

{{-- Countdown Timer --}}
@if(session('lockout_seconds'))
    <div class="mb-4 text-red-600 font-semibold">
        Too many attempts. You can try again in 
        <span id="countdown" class="inline-block bg-gray-100 px-2 py-1 rounded text-red-800 font-bold"></span>
    </div>

    <script>
        let countdownSeconds = {{ session('lockout_seconds') }};
        const countdownEl = document.getElementById('countdown');

        function updateCountdown() {
            if (countdownSeconds <= 0) {
                countdownEl.innerText = "00:00";
                return;
            }

            const minutes = String(Math.floor(countdownSeconds / 60)).padStart(2, '0');
            const seconds = String(countdownSeconds % 60).padStart(2, '0');
            countdownEl.innerText = `${minutes}:${seconds}`;

            countdownSeconds--;
            setTimeout(updateCountdown, 1000);
        }

        updateCountdown();
    </script>
@endif


        <div>
            <x-input-label id="code" for="code" :value="__('Code')" />

            <div class="flex justify-center space-x-2 mt-2">
                @for ($i = 0; $i < 6; $i++)
                    <input
                        type="text"
                        name="code[]"
                        maxlength="1"
                        inputmode="numeric"
                        pattern="[0-9]*"
                        autocomplete="one-time-code"
                        class="w-12 h-12 text-center border rounded focus:outline-none focus:ring focus:border-blue-300"
                        required
                    />
                @endfor
            </div>

            <x-input-error :messages="$errors->get('code')" class="mt-2" />
        </div>

       <div class="flex justify-center mt-6">
            <x-primary-button class="px-6 py-2">
                {{ __('Verify') }}
            </x-primary-button>
        </div>
    </form>

   <div class="mt-6 text-center">
    <button
        onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
        class="text-black bg-transparent border-none p-0 m-0 hover:underline"
    >
        {{ __('Go to login page') }}
    </button>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
        @csrf
    </form>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const inputs = document.querySelectorAll('input[name="code[]"]');

        inputs.forEach((input, index) => {
            input.addEventListener('input', function () {
                if (this.value.length === 1 && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
            });

            input.addEventListener('keydown', function (e) {
                if (e.key === 'Backspace' && this.value === '' && index > 0) {
                    inputs[index - 1].focus();
                }
            });

            input.addEventListener('paste', function (e) {
                e.preventDefault();
                const paste = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '');
                if (paste.length === inputs.length) {
                    paste.split('').forEach((char, idx) => {
                        inputs[idx].value = char;
                    });
                    inputs[inputs.length - 1].focus(); 
                }
            });
        });
    });
</script>

    {{-- SweetAlert for flash messages --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if(session('success') || session('error'))
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

            <script>
            document.addEventListener("DOMContentLoaded", function () {
                @if(session('success') || session('error'))
                const isDark = document.documentElement.classList.contains('dark');
                const title = `{{ session("success") ? "Success!" : "Error!" }}`;
                const message = `{{ session('success') ?? session('error') }}`;
                const icon = `{{ session("success") ? "success" : "error" }}`;

                Swal.fire({
                    title: title,
                    text: message,
                    icon: icon,
                    confirmButtonText: 'OK',
                    timer: 3000,
                    timerProgressBar: true,
                    background: isDark ? '#1f2937' : '#ffffff',   // dark: gray‑800, light: white
                    color: isDark ? '#e5e7eb' : '#111827',         // dark: light text, light: dark text
                    customClass: {
                    popup: isDark ? 'swal-dark-popup' : 'swal-light-popup',
                    confirmButton: 'px-4 py-2 rounded' // you can conditionally add colors too
                    }
                });
                @endif
            });
            </script>

            <style>
            /* Optional: you can define these classes so you don’t have to inline many colors */
            .swal-dark-popup {
            background-color: #1f2937 !important;
            color: #e5e7eb !important;
            }
            .swal-light-popup {
            background-color: #ffffff !important;
            color: #111827 !important;
            }
</style>

    @endif

    {{-- Auto‑tab & backspace navigation for OTP inputs --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const inputs = Array.from(document.querySelectorAll('input[name="code[]"]'));
            inputs.forEach((input, idx) => {
                input.addEventListener('input', () => {
                    if (input.value && idx < inputs.length - 1) {
                        inputs[idx + 1].focus();
                    }
                });
                input.addEventListener('keydown', (e) => {
                    if (e.key === 'Backspace' && !input.value && idx > 0) {
                        inputs[idx - 1].focus();
                    }
                });
            });
            inputs[0].focus();
        });
    </script>
</x-guest-layout>
