@extends('layouts.guest-luxury')

@section('content')
<!-- Forgot Password Form -->
<form method="POST" action="{{ route('password.email') }}" x-data="{ isLoading: false }">
    @csrf

    <!-- Form Header -->
    <div class="text-center mb-8">
        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-key text-blue-600 text-2xl"></i>
        </div>
        <h2 class="text-3xl font-bold text-gray-900 mb-2">Reset Password</h2>
        <p class="text-gray-600">Enter your email to receive a reset link</p>
    </div>

    <!-- Info Box -->
    <div class="mb-8 p-4 bg-blue-50 border border-blue-200 rounded-xl">
        <div class="flex items-start">
            <i class="fas fa-info-circle text-blue-500 mt-1 mr-3"></i>
            <p class="text-sm text-blue-800 leading-relaxed">
                We'll email you instructions to reset your password. If you don't receive the email within a few minutes, check your spam folder.
            </p>
        </div>
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl">
            <div class="flex items-center">
                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                <p class="text-sm text-green-800 font-medium">{{ session('status') }}</p>
            </div>
        </div>
    @endif

    <!-- Email Address -->
    <div class="mb-8">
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

    <!-- Submit Button -->
    <button 
        type="submit" 
        :disabled="isLoading"
        class="btn-luxury w-full py-4 px-6 text-white font-semibold rounded-xl flex items-center justify-center relative mb-6"
    >
        <span x-show="!isLoading" class="flex items-center">
            <i class="fas fa-paper-plane mr-3"></i>
            Send Reset Link
        </span>
        <span x-show="isLoading" class="flex items-center">
            <i class="fas fa-spinner fa-spin mr-3"></i>
            Sending...
        </span>
    </button>

    <!-- Back to Login -->
    <div class="text-center">
        <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-800 font-medium transition-colors inline-flex items-center">
            <i class="fas fa-arrow-left mr-2"></i>
            Back to Sign In
        </a>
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
