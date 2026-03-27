<x-guest-layout>
    <div class="space-y-8">
        <div class="text-center">
            <h2 class="text-4xl font-black text-white tracking-tighter">Welcome <span class="text-violet-400">Back</span></h2>
            <p class="text-slate-400 font-medium mt-2">Log in to your colorful operations center</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <!-- Validation Errors -->
        <x-auth-validation-errors class="mb-4" :errors="$errors" />

        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf

            <!-- Email Address -->
            <div>
                <x-label for="email" :value="__('Email Address')" />
                <x-input id="email" class="block w-full" type="email" name="email" :value="old('email')" required autofocus placeholder="name@example.com" />
            </div>

            <!-- Password -->
            <div>
                <x-label for="password" :value="__('Secret Password')" />
                <x-input id="password" class="block w-full"
                                type="password"
                                name="password"
                                required autocomplete="current-password" placeholder="••••••••" />
                
                @if (Route::has('password.request'))
                    <div class="flex justify-end mt-2">
                        <a class="text-xs font-bold text-cyan-400 hover:text-cyan-300 transition-colors" href="{{ route('password.request') }}">
                            {{ __('Forgot your password?') }}
                        </a>
                    </div>
                @endif
            </div>

            <!-- Remember Me -->
            <div class="block">
                <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                    <input id="remember_me" type="checkbox" class="rounded-lg border-slate-700 bg-slate-800 text-violet-600 shadow-sm focus:border-violet-500 focus:ring focus:ring-violet-500/20" name="remember">
                    <span class="ml-3 text-sm font-bold text-slate-400 group-hover:text-slate-300 transition-colors">{{ __('Keep me logged in') }}</span>
                </label>
            </div>

            <div class="flex flex-col space-y-4 pt-4">
                <x-button class="w-full justify-center">
                    {{ __('Log Into Eye') }}
                </x-button>
                
                <p class="text-center text-sm font-bold text-slate-500">
                    New to the fleet? <a href="{{ route('register') }}" class="text-violet-400 hover:text-violet-300 transition-colors underline decoration-violet-500/30 underline-offset-4">Create account</a>
                </p>
            </div>
        </form>
    </div>
</x-guest-layout>
