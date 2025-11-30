@extends('layouts.guest-luxury')

@section('content')
<!-- Session Status -->
@if (session('status'))
    <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl">
        <div class="flex items-center">
            <i class="fas fa-check-circle text-green-500 mr-3"></i>
            <p class="text-sm text-green-800 font-medium">{{ session('status') }}</p>
        </div>
    </div>
@endif

<!-- Login Form -->
<form method="POST" action="{{ route('login') }}" x-data="{ showPassword: false, isLoading: false }">
    @csrf

    <!-- Form Header -->
    <div class="text-center mb-8">
        <h2 class="text-3xl font-bold text-gray-900 mb-2">Welcome Back</h2>
        <p class="text-gray-600">Sign in to access your account</p>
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
                autofocus 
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
                autocomplete="current-password"
                class="input-luxury w-full px-4 py-4 pl-12 pr-12 rounded-xl text-gray-900 placeholder-gray-500 focus:outline-none"
                placeholder="Enter your password"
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
    </div>

    <!-- Remember Me & Forgot Password -->
    <div class="flex items-center justify-between mb-8">
        <label class="flex items-center cursor-pointer">
            <input 
                type="checkbox" 
                name="remember" 
                class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
            >
            <span class="ml-2 text-sm text-gray-600 font-medium">Remember me</span>
        </label>
        
        @if (Route::has('password.request'))
            <a 
                href="{{ route('password.request') }}" 
                class="text-sm text-blue-600 hover:text-blue-800 font-medium transition-colors"
            >
                Forgot password?
            </a>
        @endif
    </div>

    <!-- Submit Button -->
    <button 
        type="submit" 
        :disabled="isLoading"
        class="btn-luxury w-full py-4 px-6 text-white font-semibold rounded-xl flex items-center justify-center relative"
    >
        <span x-show="!isLoading" class="flex items-center">
            <i class="fas fa-sign-in-alt mr-3"></i>
            Sign In
        </span>
        <span x-show="isLoading" class="flex items-center">
            <i class="fas fa-spinner fa-spin mr-3"></i>
            Signing in...
        </span>
    </button>

    <!-- Divider -->
    <div class="relative my-8">
        <div class="absolute inset-0 flex items-center">
            <div class="w-full border-t border-gray-200"></div>
        </div>
        <div class="relative flex justify-center text-sm">
            <span class="px-4 bg-white text-gray-500 font-medium">New to Kevin Invoice?</span>
        </div>
    </div>

    <!-- Register Link -->
    <div class="text-center">
        <p class="text-gray-600">
            Don't have an account? 
            <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-800 font-semibold transition-colors">
                Create your account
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
