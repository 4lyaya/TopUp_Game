@extends('layouts.admin')

@section('title', 'Edit User')

@section('content')
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center gap-3 mb-2">
                <a href="{{ route('admin.users.index') }}" class="text-primary hover:text-gaming-blue transition-colors">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <h1 class="text-3xl font-bold gaming-title neon-text">Edit User</h1>
            </div>
            <p class="text-gray-400">Perbarui informasi pengguna di bawah ini</p>
        </div>

        <!-- User Info Card -->
        <div class="gaming-card rounded-xl p-6 mb-6">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-full bg-primary/20 flex items-center justify-center">
                    <i class="fa-solid fa-user text-2xl text-primary"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold gaming-title">{{ $user->name }}</h3>
                    <p class="text-sm text-gray-400">{{ $user->email }}</p>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="text-xs px-2 py-1 bg-green-500/20 text-green-400 rounded-full">
                            <i class="fa-solid fa-circle text-xs mr-1"></i>Active
                        </span>
                        <span class="text-xs text-gray-500">
                            <i class="fa-solid fa-calendar-alt mr-1"></i>Joined {{ $user->created_at->format('d M Y') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Form -->
        <div class="gaming-card rounded-xl p-6">
            <form method="POST" action="{{ route('admin.users.update', $user) }}">
                @csrf @method('PUT')

                <!-- Name Field -->
                <div class="mb-5">
                    <label for="name" class="block text-sm font-medium mb-2 flex items-center">
                        <i class="fa-solid fa-user text-primary mr-2"></i>
                        Name
                        <span class="text-red-400 ml-1">*</span>
                    </label>
                    <div class="relative">
                        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required
                            class="w-full pl-10 pr-3 py-3 gaming-input rounded-lg focus:outline-none text-gray-100"
                            placeholder="Enter user name">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">
                            <i class="fa-solid fa-id-card"></i>
                        </span>
                    </div>
                    @error('name')
                        <div class="text-red-400 text-xs mt-1 flex items-center">
                            <i class="fa-solid fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Email Field -->
                <div class="mb-5">
                    <label for="email" class="block text-sm font-medium mb-2 flex items-center">
                        <i class="fa-solid fa-envelope text-gaming-blue mr-2"></i>
                        Email
                        <span class="text-red-400 ml-1">*</span>
                    </label>
                    <div class="relative">
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}"
                            required class="w-full pl-10 pr-3 py-3 gaming-input rounded-lg focus:outline-none text-gray-100"
                            placeholder="Enter email address">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">
                            <i class="fa-solid fa-at"></i>
                        </span>
                    </div>
                    @error('email')
                        <div class="text-red-400 text-xs mt-1 flex items-center">
                            <i class="fa-solid fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Balance Field -->
                <div class="mb-6">
                    <label for="balance" class="block text-sm font-medium mb-2 flex items-center">
                        <i class="fa-solid fa-wallet text-yellow-400 mr-2"></i>
                        Balance
                        <span class="text-red-400 ml-1">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">
                            <span class="text-sm">Rp</span>
                        </div>
                        <input id="balance" name="balance" type="number" step="0.01"
                            value="{{ old('balance', $user->balance) }}" required
                            class="w-full pl-12 pr-3 py-3 gaming-input rounded-lg focus:outline-none text-gray-100"
                            placeholder="0.00">
                    </div>
                    @error('balance')
                        <div class="text-red-400 text-xs mt-1 flex items-center">
                            <i class="fa-solid fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-3">
                    <button type="submit"
                        class="flex-1 px-4 py-3 rounded-lg bg-primary text-black font-bold hover:bg-green-500 transition gaming-button flex items-center justify-center">
                        <i class="fa-solid fa-save mr-2"></i>Update User
                    </button>
                    <a href="{{ route('admin.users.index') }}"
                        class="flex-1 px-4 py-3 rounded-lg bg-dark border border-primary/30 text-primary font-bold hover:bg-primary/10 transition flex items-center justify-center">
                        <i class="fa-solid fa-times mr-2"></i>Cancel
                    </a>
                </div>
            </form>
        </div>

        <!-- Additional Actions -->
        <div class="mt-6 p-4 bg-red-900/20 border border-red-500/30 rounded-lg">
            <h3 class="font-bold text-red-400 mb-2 flex items-center">
                <i class="fa-solid fa-exclamation-triangle mr-2"></i>
                Danger Zone
            </h3>
            <p class="text-sm text-red-300/80 mb-3">
                Once you delete a user, there is no going back. Please be certain.
            </p>
            <button
                class="px-4 py-2 rounded-lg bg-red-500/20 border border-red-500/30 text-red-400 font-medium hover:bg-red-500/30 transition flex items-center">
                <i class="fa-solid fa-trash mr-2"></i>Delete User Account
            </button>
        </div>
    </div>
@endsection
