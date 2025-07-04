<x-guest-layout>
    <x-authentication-card>

        <x-slot name="logo">
            <a href="/">
                <img src="{{ asset('images/logoaps.png') }}" alt="Logo" style="width: 180px;" >
            </a>
        </x-slot>
        <x-validation-errors class="mb-4" />

        @session('status')
            <div class="mb-4 font-medium text-sm text-green-600 dark:text-green-400">
                {{ $value }}
            </div>
        @endsession

{{--         <form method="POST" action="{{ route('login') }}"> --}}
        <form method="POST" action="{{ route('login.store') }}">

            @csrf


            <div>
                <x-label for="username" value="{{ __('Nombre de Usuario') }}" />
                <x-input id="username" class="block mt-1 w-full text-gray-800" type="text" 
                name="username" :value="old('username')" required autofocus autocomplete="username" />
            </div>
            <div class="mt-4">
                <x-label for="password" value="{{ __('Contraseña') }}" />
                <x-input id="password" class="block mt-1 w-full text-gray-800" type="password" 
                name="password" required autocomplete="current-password" />
            </div>


            <div class="flex items-center justify-end mt-4">
                @if (Route::has('password.request'))

                @endif

                <x-button class="ms-4">
                    {{ __('Log in') }}
                </x-button>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>
