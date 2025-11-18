<section>
    <header>
        <h2 class="text-lg font-medium text-black dark:text-white">
            {{ __('Update Password') }}
        </h2>

        <p class="mt-1 text-sm text-black dark:text-white">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form id="update-password-form" method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <div>
            <x-input-label for="update_password_current_password" class="text-black dark:text-white" :value="__('Current Password')" />
            <x-text-input id="update_password_current_password" name="current_password" type="password" class="mt-1 block w-full bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password" class="text-black dark:text-white" :value="__('New Password')" />
            <x-text-input id="update_password_password" name="password" type="password" class="mt-1 block w-full bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" class="text-black dark:text-white" :value="__('Confirm Password')" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full bg-white dark:bg-gray-800 rounded-lg shadow text-black dark:text-white" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button type="button" onclick="confirmPasswordUpdate()">{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'password-updated')
                <script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Password Updated!',
                        text: 'Your password has been updated successfully.',
                        confirmButtonText: 'OK'
                    });
                </script>
            @endif
        </div>
    </form>
</section>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  function isDarkMode() {
    return document.documentElement.classList.contains('dark');
  }

  function confirmPasswordUpdate() {
    const dark = isDarkMode();
    Swal.fire({
      title: 'Are you sure?',
      text: "Do you really want to update your password?",
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: 'Yes, update it!',
      cancelButtonText: 'Cancel',
      theme: 'auto',  
      background: dark ? '#1f2937' : '#f3f4f6', 
      color: dark ? '#e5e7eb' : '#000000',      
      customClass: {
        popup: 'rounded-lg shadow-lg',
        confirmButton: 'bg-primaryBlue text-white px-4 py-2 rounded',
        cancelButton: 'bg-gray-500 text-white px-4 py-2 rounded'
      }
    }).then((result) => {
      if (result.isConfirmed) {
        document.getElementById('update-password-form').submit();
      }
    });
  }

  document.getElementById('update-password-form').addEventListener('click', confirmPasswordUpdate);
</script>

