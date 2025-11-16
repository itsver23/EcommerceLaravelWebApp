<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <div class="mt-4">
            {!! NoCaptcha::renderjs() !!}
            {!! NoCaptcha::display() !!}
            @if ($errors->has('g-reCaptcha-response'))
                <span class="text-sm text-red-600">
                    {{ $errors->first('g-reCaptcha-response') }}
                </span>
            @endif
        </div>
        <br>
        <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>

        <x-primary-button class="ms-3">
            @if (Route::has('register'))
                <a class="" href="{{ route('register') }}">
                    {{ __('Register') }}
                </a>
            @endif
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
