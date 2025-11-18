<x-guest-layout>
    <div class="mb-4 text-sm text-black-800 dark:text-gray-200">
        For security, please confirm your password before continuing.
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div>
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" class="block mt-1 w-full bg-gray-100 dark:bg-gray-800 rounded-lg shadow text-black-800 dark:text-gray-200" 
                type="password" 
                name="password" 
                required 
                autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>
        
        <div class="flex justify-end mt-4 float-left">
            <x-primary-button>  
                <a href="{{ route('dashboard') }}">{{ __('Back') }}</a> 
            </x-primary-button>
        </div>
        <div class="flex justify-end mt-4">
            <x-primary-button>Confirm</x-primary-button>
        </div>
    </form>
</x-guest-layout>
