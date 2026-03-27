<x-guest-layout>
    <div class="space-y-8">
        <div class="text-center">
            <h2 class="text-4xl font-black text-white tracking-tighter">Join <span class="text-cyan-400">Eye</span></h2>
            <p class="text-slate-400 font-medium mt-2">Start your vibrant tracking journey today</p>
        </div>

        <!-- Validation Errors -->
        <x-auth-validation-errors class="mb-4" :errors="$errors" />

        <form method="POST" action="{{ route('register') }}" class="space-y-6">
            @csrf

            <!-- Name -->
            <div>
                <x-label for="name" :value="__('Full Name')" />
                <x-input id="name" class="block w-full" type="text" name="name" :value="old('name')" required autofocus placeholder="John Doe" />
            </div>

            <!-- Email Address -->
            <div>
                <x-label for="email" :value="__('Email Address')" />
                <x-input id="email" class="block w-full" type="email" name="email" :value="old('email')" required placeholder="john@routeeye.com" />
            </div>

            <!-- Password -->
            <div>
                <x-label for="password" :value="__('Create Password')" />
                <x-input id="password" class="block w-full"
                                type="password"
                                name="password"
                                required autocomplete="new-password" placeholder="••••••••" />
            </div>

            <!-- Confirm Password -->
            <div>
                <x-label for="password_confirmation" :value="__('Confirm Password')" />
                <x-input id="password_confirmation" class="block w-full"
                                type="password"
                                name="password_confirmation" required placeholder="••••••••" />
            </div>

            <div class="flex flex-col space-y-4 pt-4">
                <x-button class="w-full justify-center">
                    {{ __('Create My Account') }}
                </x-button>
                
                <p class="text-center text-sm font-bold text-slate-500">
                    Already have an account? <a href="{{ route('login') }}" class="text-cyan-400 hover:text-cyan-300 transition-colors underline decoration-cyan-500/30 underline-offset-4">Sign in</a>
                </p>
            </div>
        </form>
    </div>
</x-guest-layout>
