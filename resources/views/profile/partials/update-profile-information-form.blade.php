<section class=" bg-white dark:bg-gray-800 rounded-lg text-black dark:text-white">
    <header>
        <h2 class="text-lg font-medium text-black dark:text-white">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-black dark:text-white">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6" id="profile-update-form">

        @csrf
        @method('patch')


        <div class="relative w-32 h-32 mx-auto">
    <!-- Profile Image -->
    <img
        src="{{ Auth::user()->image ? asset('storage/' . Auth::user()->image) : asset('images/default-user.png') }}"
        alt="Profile Photo"
        class="w-32 h-32 rounded-full object-cover border-4 border-white shadow-md"
    />

    <!-- Overlay and File Input -->
    <label for="image-upload"
           class="absolute inset-0 bg-black bg-opacity-50 rounded-full flex items-center justify-center cursor-pointer opacity-0 hover:opacity-100 transition-opacity duration-300">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24"
             stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M15 10l4.553-4.553a1.25 1.25 0 00-1.768-1.768L13 8.232M5 13l4 4L19 7" />
        </svg>
        <input id="image-upload" name="image" type="file" class="hidden" accept="image/*">
    </label>
</div>

        <div>
            <x-input-label for="name" class="text-black dark:text-white" :value="__('Name')" />
            <p>{{ Auth::check() ? Auth::user()->name : ''}}</p>
        </div>

        <div>
            <x-input-label for="contact" class="text-black dark:text-white" :value="__('Contact No.')" />
            <x-text-input id="contact" name="contact" type="text" class="mt-1 block w-full bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white" :value="old('contact',$user->contact)" required autofocus autocomplete="contact" />
            <x-input-error class="mt-2" :messages="$errors->get('contact')" />
        </div>

        <div>
            <x-input-label for="email" class="text-black dark:text-white" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

   
        <div class="flex items-center gap-4">
            <x-primary-button type="button" id="save-button">{{ __('Save') }}</x-primary-button>

           @if (session('status') === 'profile-updated')
            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    const isDark = document.documentElement.classList.contains('dark');

                    Swal.fire({
                        icon: 'success',
                        title: 'Profile Updated!',
                        text: 'Your profile information has been updated successfully.',
                        confirmButtonText: 'OK',
                        background: isDark ? '#1f2937' : '#ffffff', // Tailwind gray-800 or white
                        color: isDark ? '#e5e7eb' : '#111827',       // Tailwind gray-200 or gray-900
                        customClass: {
                            popup: 'rounded-lg shadow-lg',
                            confirmButton: 'bg-green-600 hover:bg-green-700 focus:ring-2 focus:ring-green-400 text-white px-4 py-2 rounded'
                        },
                        didOpen: () => {
                            if (isDark) {
                                const popup = Swal.getPopup();
                                popup.classList.add('dark');
                            }
                        }
                    });
                });
            </script>
            @endif

        </div>
    </div>
    </form>
        @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-green-600">
            {{ __('A new verification link has been sent to the email address you provided.') }}
        </div>
    @endif

    <div class="mt-4 flex -right items-center ">
        
</section>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
  function isDarkMode() {
    return document.documentElement.classList.contains('dark');
  }

  document.getElementById('save-button').addEventListener('click', () => {
    Swal.fire({
      title: 'Are you sure?',
      text: "Do you want to update your profile information?",
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: 'Yes, update it!',
      cancelButtonText: 'Cancel',
      background: isDarkMode() ? '#1f2937' : '#f3f4f6',
      color: isDarkMode() ? '#e5e7eb' : '#000000',
      customClass: {
        popup: 'rounded-lg shadow-lg',
        confirmButton: 'bg-primaryBlue text-white px-4 py-2 rounded',
        cancelButton: 'bg-gray-500 text-white px-4 py-2 rounded'
      }
    }).then((result) => {
      if (result.isConfirmed) {
        document.getElementById('profile-update-form').submit();
      }
    });
  });
</script>
