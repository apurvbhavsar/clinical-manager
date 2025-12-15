<x-guest-layout>
    <form method="POST" action="{{ route('password.store') }}" id="reset-password-form">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
            <p class="mt-1 text-xs text-gray-500">Minimum 8 characters with at least one uppercase, lowercase, and number.</p>
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                                type="password"
                                name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Reset Password') }}
            </x-primary-button>
        </div>
    </form>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const validator = new FormValidator('#reset-password-form', {
                    email: [
                        { type: 'required', message: 'Email address is required.' },
                        { type: 'email', message: 'Please enter a valid email address.' }
                    ],
                    password: [
                        { type: 'required', message: 'Password is required.' },
                        { type: 'minLength', min: 8, message: 'Password must be at least 8 characters.' },
                        { 
                            type: 'pattern', 
                            regex: /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/,
                            message: 'Password must contain uppercase, lowercase, and a number.' 
                        }
                    ],
                    password_confirmation: [
                        { type: 'required', message: 'Please confirm your password.' },
                        { type: 'match', field: 'password', message: 'Passwords do not match.' }
                    ]
                }, {
                    showSuccessState: false
                });
            });
        </script>
    @endpush
</x-guest-layout>
