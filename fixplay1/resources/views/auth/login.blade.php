<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full"
                          type="email" name="email"
                          :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <div class="mt-1 flex items-center gap-2">
                {{-- input password --}}
                <x-text-input id="password"
                            class="block w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

                {{-- tombol eye --}}
                <button type="button"
                        id="togglePassword"
                        class="flex items-center justify-center
                            text-gray-400 hover:text-indigo-400 transition-colors
                            focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2
                            rounded-full bg-gray-900/40 backdrop-blur-sm w-8 h-8">
                    {{-- eye open --}}
                    <svg id="iconEyeOpen" xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2.5 12.5C4.2 8.9 7.7 6.5 12 6.5C16.3 6.5 19.8 8.9 21.5 12.5C19.8 16.1 16.3 18.5 12 18.5C7.7 18.5 4.2 16.1 2.5 12.5Z" />
                        <circle cx="12" cy="12.5" r="2.8" />
                        <circle cx="12" cy="12.5" r="0.8" />
                    </svg>

                    {{-- eye closed --}}
                    <svg id="iconEyeClosed" xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5 hidden" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 4.5L20.5 22" />
                        <path d="M4 8.5C5.9 6.4 8.7 5.2 12 5.2C16.3 5.2 19.8 7.6 21.5 11.2C20.7 12.8 19.6 14.2 18.3 15.3" />
                        <path d="M9.5 9.9C9.9 9.6 10.4 9.4 11 9.3C12.8 9.1 14.4 10.3 14.7 12.1C14.8 12.7 14.7 13.3 14.5 13.8" />
                        <path d="M6.3 12.2C5.2 13.1 4.3 14.1 3.5 15.2C5.2 18.2 8.3 19.8 12 19.8C13.4 19.8 14.7 19.5 15.9 19" />
                    </svg>
                </button>
            </div>

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>


        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox"
                       class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700
                              text-indigo-600 shadow-sm focus:ring-indigo-500
                              dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800"
                       name="remember">
                <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">
                    {{ __('Remember me') }}
                </span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 dark:text-gray-400
                          hover:text-gray-900 dark:hover:text-gray-100 rounded-md
                          focus:outline-none focus:ring-2 focus:ring-offset-2
                          focus:ring-indigo-500 dark:focus:ring-offset-gray-800"
                   href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>

    {{-- Script toggle password --}}
    <script>
        const togglePasswordBtn = document.getElementById('togglePassword');
        const passwordField    = document.getElementById('password');
        const iconEyeOpen      = document.getElementById('iconEyeOpen');
        const iconEyeClosed    = document.getElementById('iconEyeClosed');

        togglePasswordBtn.addEventListener('click', () => {
            const isHidden = passwordField.getAttribute('type') === 'password';

            // toggle type
            passwordField.setAttribute('type', isHidden ? 'text' : 'password');

            // toggle icon
            iconEyeOpen.classList.toggle('hidden', !isHidden);
            iconEyeClosed.classList.toggle('hidden', isHidden);
        });
    </script>
</x-guest-layout>
