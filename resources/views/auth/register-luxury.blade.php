@extends('layouts.guest-luxury')

@section('content')
<!-- Register Form -->
<form method="POST" action="{{ route('register') }}" x-data="{ showPassword: false, showConfirmPassword: false, isLoading: false }">
    @csrf

    <!-- Form Header -->
    <div class="text-center mb-8">
        <h2 class="text-3xl font-bold text-gray-900 mb-2">Create Account</h2>
        <p class="text-gray-600">Join Kevin Invoice to streamline your billing</p>
    </div>

    <!-- Name -->
    <div class="mb-6">
        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
            <i class="fas fa-user mr-2 text-blue-500"></i>
            Full Name
        </label>
        <div class="relative">
            <input 
                id="name" 
                type="text" 
                name="name" 
                value="{{ old('name') }}" 
                required 
                autofocus 
                autocomplete="name"
                class="input-luxury w-full px-4 py-4 pl-12 rounded-xl text-gray-900 placeholder-gray-500 focus:outline-none"
                placeholder="Enter your full name"
            >
            <i class="fas fa-user absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
        </div>
        @error('name')
            <div class="mt-2 flex items-center text-red-600 text-sm">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <span class="font-medium">{{ $message }}</span>
            </div>
        @enderror
    </div>

    <!-- Email Address -->
    <div class="mb-6">
        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
            <i class="fas fa-envelope mr-2 text-blue-500"></i>
            Email Address
        </label>
        <div class="relative">
            <input 
                id="email" 
                type="email" 
                name="email" 
                value="{{ old('email') }}" 
                required 
                autocomplete="username"
                class="input-luxury w-full px-4 py-4 pl-12 rounded-xl text-gray-900 placeholder-gray-500 focus:outline-none"
                placeholder="Enter your email address"
            >
            <i class="fas fa-envelope absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
        </div>
        @error('email')
            <div class="mt-2 flex items-center text-red-600 text-sm">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <span class="font-medium">{{ $message }}</span>
            </div>
        @enderror
    </div>

    <!-- Password -->
    <div class="mb-6">
        <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
            <i class="fas fa-lock mr-2 text-blue-500"></i>
            Password
        </label>
        <div class="relative">
            <input 
                id="password" 
                :type="showPassword ? 'text' : 'password'"
                name="password" 
                required 
                autocomplete="new-password"
                class="input-luxury w-full px-4 py-4 pl-12 pr-12 rounded-xl text-gray-900 placeholder-gray-500 focus:outline-none"
                placeholder="Create a strong password"
            >
            <i class="fas fa-lock absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
            <button 
                type="button" 
                @click="showPassword = !showPassword"
                class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors"
            >
                <i class="fas" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
            </button>
        </div>
        @error('password')
            <div class="mt-2 flex items-center text-red-600 text-sm">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <span class="font-medium">{{ $message }}</span>
            </div>
        @enderror
        <!-- Password Requirements -->
        <div class="mt-3 p-3 bg-blue-50 border border-blue-200 rounded-lg">
            <div class="flex items-start">
                <i class="fas fa-info-circle text-blue-500 mt-0.5 mr-2"></i>
                <div class="text-xs text-blue-800">
                    <p class="font-medium mb-1">Password must contain:</p>
                    <ul class="space-y-1">
                        <li>• At least 8 characters</li>
                        <li>• 1 uppercase letter</li>
                        <li>• 1 lowercase letter</li>
                        <li>• 1 number</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Confirm Password -->
    <div class="mb-6">
        <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">
            <i class="fas fa-lock mr-2 text-blue-500"></i>
            Confirm Password
        </label>
        <div class="relative">
            <input 
                id="password_confirmation" 
                :type="showConfirmPassword ? 'text' : 'password'"
                name="password_confirmation" 
                required 
                autocomplete="new-password"
                class="input-luxury w-full px-4 py-4 pl-12 pr-12 rounded-xl text-gray-900 placeholder-gray-500 focus:outline-none"
                placeholder="Confirm your password"
            >
            <i class="fas fa-lock absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
            <button 
                type="button" 
                @click="showConfirmPassword = !showConfirmPassword"
                class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors"
            >
                <i class="fas" :class="showConfirmPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
            </button>
        </div>
        @error('password_confirmation')
            <div class="mt-2 flex items-center text-red-600 text-sm">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <span class="font-medium">{{ $message }}</span>
            </div>
        @enderror
    </div>

    <!-- Terms and Conditions -->
    <div class="mb-8">
        <label class="flex items-start cursor-pointer">
            <input 
                type="checkbox" 
                name="terms" 
                required
                class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 mt-1"
            >
            <span class="ml-3 text-sm text-gray-600 leading-relaxed">
                I agree to the 
                <a href="#" class="text-blue-600 hover:text-blue-800 font-medium transition-colors">Terms of Service</a> 
                and 
                <a href="#" class="text-blue-600 hover:text-blue-800 font-medium transition-colors">Privacy Policy</a>
            </span>
        </label>
    </div>

    <!-- Submit Button -->
    <button 
        type="submit" 
        :disabled="isLoading"
        class="btn-luxury w-full py-4 px-6 text-white font-semibold rounded-xl flex items-center justify-center relative"
    >
        <span x-show="!isLoading" class="flex items-center">
            <i class="fas fa-user-plus mr-3"></i>
            Create Account
        </span>
        <span x-show="isLoading" class="flex items-center">
            <i class="fas fa-spinner fa-spin mr-3"></i>
            Creating account...
        </span>
    </button>

    <!-- Divider -->
    <div class="relative my-8">
        <div class="absolute inset-0 flex items-center">
            <div class="w-full border-t border-gray-200"></div>
        </div>
        <div class="relative flex justify-center text-sm">
            <span class="px-4 bg-white text-gray-500 font-medium">Already have an account?</span>
        </div>
    </div>

    <!-- Login Link -->
    <div class="text-center">
        <p class="text-gray-600">
            Sign in to your existing account
            <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-800 font-semibold transition-colors ml-1">
                Sign In
            </a>
        </p>
    </div>
</form>

<script>
    // Add loading state on form submission
    document.querySelector('form').addEventListener('submit', function() {
        if (window.Alpine && window.Alpine.$data) {
            const data = window.Alpine.$data(this);
            if (data) data.isLoading = true;
        }
    });
</script>
@endsection
