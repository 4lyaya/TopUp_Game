@extends('layouts.auth')

@section('title', 'Login')

@section('auth-subtitle', 'Masuk ke akun Anda')

@section('content')
    <div x-data="{ showPass: false }" class="gaming-card rounded-2xl p-8 transform transition-all duration-300 hover:scale-[1.02]">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center mb-4">
                <div class="relative">
                    <i class="fa-solid fa-gamepad text-primary text-5xl floating-icon"></i>
                    <div class="absolute inset-0 rounded-full bg-primary/20 blur-md animate-pulse-slow"></div>
                </div>
            </div>
            <h1 class="text-3xl font-bold tracking-widest gaming-title neon-text">
                TOPUP<span class="text-primary">GAME</span>
            </h1>
            <p class="text-sm text-gray-400 mt-2">Sign in to continue</p>
        </div>

        <!-- Success Message -->
        @if (session('success'))
            <div
                class="mb-6 text-sm text-green-400 bg-green-900/20 border border-green-500 rounded-lg px-4 py-3 flex items-center">
                <i class="fa-solid fa-check-circle mr-2"></i>
                {{ session('success') }}
            </div>
        @endif

        <!-- Login Form -->
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div class="mb-5">
                <label for="email" class="block text-sm mb-2 font-medium">Email</label>
                <div class="relative group">
                    <!-- Icon kiri -->
                    <span
                        class="absolute inset-y-0 left-3 flex items-center text-gray-500 group-focus-within:text-primary transition-colors">
                        <i class="fa-solid fa-envelope"></i>
                    </span>

                    <!-- Input -->
                    <input id="email" name="email" type="email" required autofocus
                        class="w-full pl-10 pr-3 py-3 gaming-input rounded-lg focus:outline-none text-gray-100"
                        placeholder="you@example.com">
                </div>

                @error('email')
                    <div class="text-red-400 text-xs mt-1 flex items-center">
                        <i class="fa-solid fa-exclamation-circle mr-1"></i>
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-6">
                <label for="password" class="block text-sm mb-2 font-medium">Password</label>
                <div class="relative group">
                    <!-- Icon kiri -->
                    <span
                        class="absolute inset-y-0 left-3 flex items-center text-gray-500 group-focus-within:text-primary transition-colors">
                        <i class="fa-solid fa-lock"></i>
                    </span>

                    <!-- Input -->
                    <input id="password" name="password" :type="showPass ? 'text' : 'password'" required
                        class="w-full pl-10 pr-10 py-3 gaming-input rounded-lg focus:outline-none text-gray-100"
                        placeholder="••••••••">

                    <!-- Toggle password -->
                    <button type="button" @click="showPass = !showPass"
                        class="absolute inset-y-0 right-3 flex items-center text-gray-400 hover:text-primary transition-colors">
                        <i :class="showPass ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye'"></i>
                    </button>
                </div>

                @error('password')
                    <div class="text-red-400 text-xs mt-1 flex items-center">
                        <i class="fa-solid fa-exclamation-circle mr-1"></i>
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Remember Me & Forgot Password -->
            {{-- <div class="flex items-center justify-between mb-6">
                <label class="flex items-center text-sm">
                    <input type="checkbox" name="remember"
                        class="w-4 h-4 text-primary bg-dark border-primary/30 rounded focus:ring-primary focus:ring-2">
                    <span class="ml-2 text-gray-400">Remember me</span>
                </label>
                <a href="#" class="text-sm text-primary hover:underline">Forgot password?</a>
            </div> --}}

            <!-- Submit Button -->
            <button type="submit"
                class="w-full py-3 rounded-lg bg-primary text-black font-bold hover:bg-green-500 transition gaming-button">
                <i class="fa-solid fa-right-to-bracket mr-2"></i>Login
            </button>
        </form>

        <!-- Social Login -->
        {{-- <div class="mt-6">
            <div class="relative">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-primary/20"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="px-4 bg-transparent text-gray-400">Atau masuk dengan</span>
                </div>
            </div>

            <div class="mt-4 grid grid-cols-3 gap-2">
                <button
                    class="flex items-center justify-center py-2 px-4 border border-primary/30 rounded-lg hover:bg-primary/10 transition">
                    <i class="fab fa-google text-gaming-blue"></i>
                </button>
                <button
                    class="flex items-center justify-center py-2 px-4 border border-primary/30 rounded-lg hover:bg-primary/10 transition">
                    <i class="fab fa-facebook text-gaming-blue"></i>
                </button>
                <button
                    class="flex items-center justify-center py-2 px-4 border border-primary/30 rounded-lg hover:bg-primary/10 transition">
                    <i class="fab fa-discord text-gaming-purple"></i>
                </button>
            </div>
        </div> --}}
    </div>
@endsection

@section('auth-footer')
    Belum punya akun?
    <a href="{{ route('register') }}" class="text-primary hover:underline font-medium">Daftar sekarang</a>
@endsection
