<x-guest-layout>
    <!-- 1. Background Image Layer -->
    <div class="fixed inset-0 z-0 bg-cover bg-center" 
         style="background-image: url('https://images.unsplash.com/photo-1497366754035-f200968a6e72?q=80&w=2301&auto=format&fit=crop');">
    </div>

    <!-- 2. Content Layer -->
    <div class="relative z-10 flex items-center justify-center w-full px-4 py-8">
         
        <!-- Glassmorphism Box -->
        <div class="w-full max-w-md p-8 bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl shadow-xl text-white">
            
            <h2 class="text-center text-2xl font-semibold mb-6">Sign Up</h2>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <div>
                    <x-input-label for="name" :value="__('Name')" class="text-white/90" />
                    <x-text-input id="name" class="block mt-1 w-full bg-white/20 border-white/20 text-white placeholder-white/70 rounded-lg focus:ring-green-500 focus:border-green-500" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Enter your name" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-300" />
                </div>

                <!-- Email Address -->
                <div class="mt-4">
                    <x-input-label for="email" :value="__('Email')" class="text-white/90" />
                    <x-text-input id="email" class="block mt-1 w-full bg-white/20 border-white/20 text-white placeholder-white/70 rounded-lg focus:ring-green-500 focus:border-green-500" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="Enter your email" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-300" />
                </div>

                <!-- Password -->
                <div class="mt-4">
                    <x-input-label for="password" :value="__('Password')" class="text-white/90" />

                    <x-text-input id="password" class="block mt-1 w-full bg-white/20 border-white/20 text-white placeholder-white/70 rounded-lg focus:ring-green-500 focus:border-green-500"
                                    type="password"
                                    name="password"
                                    required autocomplete="new-password" placeholder="Enter password" />

                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-300" />
                </div>

                <!-- Confirm Password -->
                <div class="mt-4">
                    <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-white/90" />

                    <x-text-input id="password_confirmation" class="block mt-1 w-full bg-white/20 border-white/20 text-white placeholder-white/70 rounded-lg focus:ring-green-500 focus:border-green-500"
                                    type="password"
                                    name="password_confirmation" required autocomplete="new-password" placeholder="Confirm password" />

                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-300" />
                </div>

                <div class="flex items-center justify-end mt-6">
                    <a class="underline text-sm text-white/80 hover:text-white rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 me-3" href="{{ route('login') }}">
                        {{ __('Already registered?') }}
                    </a>

                    <x-primary-button class="bg-green-500 hover:bg-green-600 rounded-lg">
                        {{ __('Register') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>