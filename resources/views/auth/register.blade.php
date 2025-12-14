<x-guest-layout>
    <div class="mb-8 text-center">
        <div class="mb-4">
            <div class="w-16 h-16 bg-purple-gradient rounded-2xl flex items-center justify-center mx-auto shadow-lg glow-blue">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                </svg>
            </div>
        </div>
        <h2 class="text-3xl font-black text-gradient-blue mb-3 text-shadow">Join VideoHub</h2>
        <p class="text-gray-400 text-lg">Create your account and start streaming today</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-6" x-data="{ loading: false, passwordStrength: 0 }" @submit="loading = true">
        @csrf

        <!-- Name -->
        <div class="space-y-2">
            <x-input-label for="name" :value="__('Full Name')" class="text-gray-300 font-semibold text-sm" />
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <x-text-input id="name" 
                    class="input-midnight block w-full pl-12 pr-4 py-4 text-white placeholder-gray-500 rounded-2xl border-0 focus:ring-2 focus:ring-purple-500/50 transition-all duration-300" 
                    type="text" 
                    name="name"
                    :value="old('name')" 
                    required 
                    autofocus 
                    autocomplete="name" 
                    placeholder="Enter your full name" />
            </div>
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-400" />
        </div>

        <!-- Email Address -->
        <div class="space-y-2">
            <x-input-label for="email" :value="__('Email Address')" class="text-gray-300 font-semibold text-sm" />
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                    </svg>
                </div>
                <x-text-input id="email" 
                    class="input-midnight block w-full pl-12 pr-4 py-4 text-white placeholder-gray-500 rounded-2xl border-0 focus:ring-2 focus:ring-purple-500/50 transition-all duration-300" 
                    type="email" 
                    name="email"
                    :value="old('email')" 
                    required 
                    autocomplete="username" 
                    placeholder="Enter your email address" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400" />
        </div>

        <!-- Password -->
        <div class="space-y-2">
            <x-input-label for="password" :value="__('Password')" class="text-gray-300 font-semibold text-sm" />
            <div class="relative" x-data="{ showPassword: false }">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <x-text-input id="password" 
                    class="input-midnight block w-full pl-12 pr-12 py-4 text-white placeholder-gray-500 rounded-2xl border-0 focus:ring-2 focus:ring-purple-500/50 transition-all duration-300" 
                    ::type="showPassword ? 'text' : 'password'" 
                    name="password"
                    required 
                    autocomplete="new-password" 
                    placeholder="Create a strong password"
                    @input="passwordStrength = $event.target.value.length >= 8 ? ($event.target.value.match(/[A-Z]/) && $event.target.value.match(/[0-9]/) ? 3 : 2) : ($event.target.value.length >= 4 ? 1 : 0)" />
                <button type="button" 
                    class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-300 transition-colors"
                    @click="showPassword = !showPassword">
                    <svg x-show="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <svg x-show="showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"/>
                    </svg>
                </button>
            </div>
            
            <!-- Password Strength Indicator -->
            <div class="mt-2">
                <div class="flex space-x-1 mb-1">
                    <div class="h-1 flex-1 rounded-full" :class="passwordStrength >= 1 ? 'bg-red-500' : 'bg-gray-600'"></div>
                    <div class="h-1 flex-1 rounded-full" :class="passwordStrength >= 2 ? 'bg-yellow-500' : 'bg-gray-600'"></div>
                    <div class="h-1 flex-1 rounded-full" :class="passwordStrength >= 3 ? 'bg-green-500' : 'bg-gray-600'"></div>
                </div>
                <p class="text-xs text-gray-400" x-text="passwordStrength === 0 ? 'Enter a password' : passwordStrength === 1 ? 'Weak password' : passwordStrength === 2 ? 'Good password' : 'Strong password'"></p>
            </div>
            
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400" />
        </div>

        <!-- Confirm Password -->
        <div class="space-y-2">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-gray-300 font-semibold text-sm" />
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <x-text-input id="password_confirmation" 
                    class="input-midnight block w-full pl-12 pr-4 py-4 text-white placeholder-gray-500 rounded-2xl border-0 focus:ring-2 focus:ring-purple-500/50 transition-all duration-300" 
                    type="password"
                    name="password_confirmation" 
                    required 
                    autocomplete="new-password" 
                    placeholder="Confirm your password" />
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-400" />
        </div>

        <!-- Terms and Privacy -->
        <div class="flex items-start space-x-3 pt-2">
            <input type="checkbox" id="terms" required 
                class="mt-1 rounded border-gray-600 bg-midnight-800/50 text-purple-500 focus:ring-purple-500/30 focus:ring-offset-0 transition-all">
            <label for="terms" class="text-sm text-gray-400 leading-relaxed">
                I agree to the <a href="#" class="text-purple-400 hover:text-purple-300 underline">Terms of Service</a> 
                and <a href="#" class="text-purple-400 hover:text-purple-300 underline">Privacy Policy</a>
            </label>
        </div>

        <!-- Submit Buttons -->
        <div class="space-y-6 pt-4">
            <button type="submit" 
                class="w-full py-4 text-lg font-bold rounded-2xl flex items-center justify-center group relative overflow-hidden bg-purple-gradient hover:shadow-lg text-white shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300 focus:outline-none focus:ring-4 focus:ring-purple-500/30"
                :disabled="loading">
                <div x-show="!loading" class="flex items-center">
                    <svg class="w-5 h-5 mr-3 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                    {{ __('Create Your Account') }}
                </div>
                <div x-show="loading" class="flex items-center">
                    <div class="w-5 h-5 border-2 border-white/30 border-t-white rounded-full animate-spin mr-3"></div>
                    Creating account...
                </div>
            </button>

            <div class="text-center pt-6 border-t border-white/10">
                <p class="text-gray-400 text-sm mb-3">Already have an account?</p>
                <a href="{{ route('login') }}"
                    class="inline-flex items-center px-6 py-3 bg-white/5 hover:bg-white/10 text-white font-semibold rounded-xl border border-white/20 hover:border-white/30 transition-all duration-300 group">
                    <svg class="w-5 h-5 mr-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                    </svg>
                    Sign In Instead
                </a>
            </div>
        </div>
    </form>

    <!-- Benefits Section -->
    <div class="mt-8 pt-6 border-t border-white/10">
        <p class="text-center text-gray-500 text-sm mb-4">What you'll get with VideoHub:</p>
        <div class="space-y-3">
            <div class="flex items-center space-x-3 text-sm text-gray-400">
                <div class="w-5 h-5 bg-green-500/20 rounded-full flex items-center justify-center">
                    <svg class="w-3 h-3 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <span>Unlimited access to premium content</span>
            </div>
            <div class="flex items-center space-x-3 text-sm text-gray-400">
                <div class="w-5 h-5 bg-green-500/20 rounded-full flex items-center justify-center">
                    <svg class="w-3 h-3 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <span>HD streaming on all devices</span>
            </div>
            <div class="flex items-center space-x-3 text-sm text-gray-400">
                <div class="w-5 h-5 bg-green-500/20 rounded-full flex items-center justify-center">
                    <svg class="w-3 h-3 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <span>Personalized recommendations</span>
            </div>
        </div>
    </div>
</x-guest-layout>