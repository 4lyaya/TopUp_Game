@extends('layouts.auth')

@section('title', 'Register')

@section('auth-subtitle', 'Buat akun baru')

@section('content')
    <div x-data="{ showPass: false, showConfirm: false }" class="gaming-card rounded-2xl p-8 transform transition-all duration-300 hover:scale-[1.02]">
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
            <p class="text-sm text-gray-400 mt-2">Create your account</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div class="mb-4">
                <label for="name" class="block text-sm mb-2 font-medium">Username</label>
                <div class="relative group">
                    <!-- Icon kiri -->
                    <span
                        class="absolute inset-y-0 left-3 flex items-center text-gray-500 group-focus-within:text-primary transition-colors">
                        <i class="fa-solid fa-user"></i>
                    </span>

                    <input id="name" name="name" type="text" required autofocus
                        class="w-full pl-10 pr-3 py-3 gaming-input rounded-lg focus:outline-none text-gray-100"
                        placeholder="NarutoUzumaki">
                </div>
                @error('name')
                    <div class="text-red-400 text-xs mt-1 flex items-center">
                        <i class="fa-solid fa-exclamation-circle mr-1"></i>
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Email -->
            <div class="mb-4">
                <label for="email" class="block text-sm mb-2 font-medium">Email</label>
                <div class="relative group">
                    <span
                        class="absolute inset-y-0 left-3 flex items-center text-gray-500 group-focus-within:text-primary transition-colors">
                        <i class="fa-solid fa-envelope"></i>
                    </span>

                    <input id="email" name="email" type="email" required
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
            <div class="mb-4">
                <label for="password" class="block text-sm mb-2 font-medium">Password</label>
                <div class="relative group">
                    <span
                        class="absolute inset-y-0 left-3 flex items-center text-gray-500 group-focus-within:text-primary transition-colors">
                        <i class="fa-solid fa-lock"></i>
                    </span>

                    <input id="password" name="password" :type="showPass ? 'text' : 'password'" required
                        class="w-full pl-10 pr-10 py-3 gaming-input rounded-lg focus:outline-none text-gray-100"
                        placeholder="••••••••">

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

                <!-- Password Strength Indicator -->
                <div class="mt-2">
                    <div class="flex items-center space-x-1">
                        <div class="h-1 flex-1 bg-gray-700 rounded"></div>
                        <div class="h-1 flex-1 bg-gray-700 rounded"></div>
                        <div class="h-1 flex-1 bg-gray-700 rounded"></div>
                        <div class="h-1 flex-1 bg-gray-700 rounded"></div>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Use 8+ characters with a mix of letters, numbers & symbols</p>
                </div>
            </div>

            <!-- Password Confirmation -->
            <div class="mb-6">
                <label for="password_confirmation" class="block text-sm mb-2 font-medium">Confirm Password</label>
                <div class="relative group">
                    <span
                        class="absolute inset-y-0 left-3 flex items-center text-gray-500 group-focus-within:text-primary transition-colors">
                        <i class="fa-solid fa-lock"></i>
                    </span>

                    <input id="password_confirmation" name="password_confirmation" :type="showConfirm ? 'text' : 'password'"
                        required class="w-full pl-10 pr-10 py-3 gaming-input rounded-lg focus:outline-none text-gray-100"
                        placeholder="••••••••">

                    <button type="button" @click="showConfirm = !showConfirm"
                        class="absolute inset-y-0 right-3 flex items-center text-gray-400 hover:text-primary transition-colors">
                        <i :class="showConfirm ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye'"></i>
                    </button>
                </div>
            </div>

            <!-- Terms and Conditions -->
            {{-- <div class="mb-6">
                <label class="flex items-start">
                    <input type="checkbox"
                        class="w-4 h-4 mt-1 text-primary bg-dark border-primary/30 rounded focus:ring-primary focus:ring-2">
                    <span class="ml-2 text-sm text-gray-400">
                        I agree to the
                        <a href="#" class="text-primary hover:underline">Terms of Service</a> and
                        <a href="#" class="text-primary hover:underline">Privacy Policy</a>
                    </span>
                </label>
            </div> --}}

            <!-- Submit -->
            <button type="submit"
                class="w-full py-3 rounded-lg bg-primary text-black font-bold hover:bg-green-500 transition gaming-button">
                <i class="fa-solid fa-user-plus mr-2"></i>Create Account
            </button>
        </form>

        <!-- Social Login -->
        {{-- <div class="mt-6">
            <div class="relative">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-primary/20"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="px-4 bg-transparent text-gray-400">Atau daftar dengan</span>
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
    Sudah punya akun?
    <a href="{{ route('login') }}" class="text-primary hover:underline font-medium">Login di sini</a>
@endsection
