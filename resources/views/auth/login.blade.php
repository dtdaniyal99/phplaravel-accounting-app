<x-guest-layout>
    <!-- 1. Background Image Layer (Yeh hamesha puri screen cover karega) -->
    <div class="fixed inset-0 z-0 bg-cover bg-center" 
         style="background-image: url('https://images.unsplash.com/photo-1497366754035-f200968a6e72?q=80&w=2301&auto=format&fit=crop');">
    </div>

    <!-- 2. Content Layer (Se `min-h-screen` hata diya taaki scroll na aaye) -->
    <div class="relative z-10 flex items-center justify-center w-full px-4 py-8">
         
        <!-- Glassmorphism Box -->
        <div class="w-full max-w-md p-8 bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl shadow-xl text-white">
            
            <!-- Session Status -->
            <x-auth-session-status class="mb-4 text-green-300" :status="session('status')" />
           <!-- <h1 class="text-center text-2xl font-semibold mb-6">Pardesi Industries Pvt Ltd</h1> -->
            <h2 class="text-center text-2xl font-semibold mb-6">Sign In</h2>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Address -->
                <div>
                    <x-input-label for="email" :value="__('Email')" class="text-white/90" />
                    <x-text-input id="email" class="block mt-1 w-full bg-white/20 border-white/20 text-white placeholder-white/70 rounded-lg focus:ring-green-500 focus:border-green-500" 
                                  type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="Enter your email" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-300" />
                </div>

                <!-- Password -->
                <div class="mt-4">
                    <x-input-label for="password" :value="__('Password')" class="text-white/90" />

                    <x-text-input id="password" class="block mt-1 w-full bg-white/20 border-white/20 text-white placeholder-white/70 rounded-lg focus:ring-green-500 focus:border-green-500"
                                  type="password"
                                  name="password"
                                  required autocomplete="current-password" placeholder="Enter your password" />

                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-300" />
                </div>

                <!-- Remember Me -->
                <div class="block mt-4">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox" class="rounded border-white/30 bg-white/20 text-green-500 shadow-sm focus:ring-green-500" name="remember">
                        <span class="ms-2 text-sm text-white/90">{{ __('Remember me') }}</span>
                    </label>
                </div>

                <div class="flex items-center justify-between mt-6">
                    <!-- Left Side: Forgot Password -->
                    <div>
                        @if (Route::has('password.request'))
                            <a class="underline text-sm text-white/80 hover:text-white rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500" href="{{ route('password.request') }}">
                                {{ __('Forgot your password?') }}
                            </a>
                        @endif
                    </div>

                    <!-- Right Side: Register & Login Buttons -->
                    <div class="flex items-center">
                        <!-- Register Button (Outline Style) -->
                        <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 bg-transparent border border-white/50 text-white font-semibold text-sm rounded-lg hover:bg-white/20 transition duration-300 me-3">
                            {{ __('Register') }}
                        </a>

                        <!-- Login Button (Solid Green) -->
                        <x-primary-button class="bg-green-500 hover:bg-green-600 rounded-lg">
                            {{ __('Log in') }}
                        </x-primary-button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>