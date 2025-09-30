@extends('layouts.admin')

@section('title', 'Add Game')

@section('content')
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center gap-3 mb-2">
                <a href="{{ route('admin.games.index') }}" class="text-primary hover:text-gaming-blue transition-colors">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <h1 class="text-3xl font-bold gaming-title neon-text">Add Game</h1>
            </div>
            <p class="text-gray-400">Tambahkan game baru ke platform kami</p>
        </div>

        <!-- Form Card -->
        <div class="gaming-card rounded-xl p-6 mb-6">
            <form method="POST" action="{{ route('admin.games.store') }}" enctype="multipart/form-data">
                @csrf

                <!-- Name Field -->
                <div class="mb-5">
                    <label for="name" class="block text-sm font-medium mb-2 flex items-center">
                        <i class="fa-solid fa-gamepad text-gaming-purple mr-2"></i>
                        Name
                        <span class="text-red-400 ml-1">*</span>
                    </label>
                    <div class="relative">
                        <input id="name" name="name" type="text" required
                            class="w-full pl-10 pr-3 py-3 gaming-input rounded-lg focus:outline-none text-gray-100"
                            placeholder="Enter game name">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">
                            <i class="fa-solid fa-signature"></i>
                        </span>
                    </div>
                    @error('name')
                        <div class="text-red-400 text-xs mt-1 flex items-center">
                            <i class="fa-solid fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Slug Field -->
                <div class="mb-5">
                    <label for="slug" class="block text-sm font-medium mb-2 flex items-center">
                        <i class="fa-solid fa-link text-gaming-blue mr-2"></i>
                        Slug (unique)
                        <span class="text-red-400 ml-1">*</span>
                    </label>
                    <div class="relative">
                        <input id="slug" name="slug" type="text" required
                            class="w-full pl-10 pr-3 py-3 gaming-input rounded-lg focus:outline-none text-gray-100"
                            placeholder="game-url-slug">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">
                            <i class="fa-solid fa-hashtag"></i>
                        </span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">URL-friendly version of the name (e.g., mobile-legends)</p>
                    @error('slug')
                        <div class="text-red-400 text-xs mt-1 flex items-center">
                            <i class="fa-solid fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Icon Field -->
                <div class="mb-5">
                    <label for="icon" class="block text-sm font-medium mb-2 flex items-center">
                        <i class="fa-solid fa-image text-gaming-pink mr-2"></i>
                        Game Icon
                        <span class="text-gray-500 ml-1">(optional)</span>
                    </label>
                    <div class="relative">
                        <input id="icon" name="icon" type="file" accept="image/*"
                            class="w-full pl-10 pr-3 py-3 gaming-input rounded-lg focus:outline-none text-gray-100 file:mr-3 file:px-3 file:py-1 file:rounded file:border-0 file:bg-primary file:text-black">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">
                            <i class="fa-solid fa-upload"></i>
                        </span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Optimal size: 256x256 pixels. Supported formats: JPG, PNG</p>
                    @error('icon')
                        <div class="text-red-400 text-xs mt-1 flex items-center">
                            <i class="fa-solid fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Description Field -->
                <div class="mb-6">
                    <label for="description" class="block text-sm font-medium mb-2 flex items-center">
                        <i class="fa-solid fa-align-left text-primary mr-2"></i>
                        Description
                        <span class="text-red-400 ml-1">*</span>
                    </label>
                    <div class="relative">
                        <textarea id="description" name="description" rows="4"
                            class="w-full pl-10 pr-3 py-3 gaming-input rounded-lg focus:outline-none text-gray-100 resize-none"
                            placeholder="Enter game description..."></textarea>
                        <span class="absolute left-3 top-3 text-gray-500">
                            <i class="fa-solid fa-file-lines"></i>
                        </span>
                    </div>
                    @error('description')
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
                        <i class="fa-solid fa-plus mr-2"></i>Add Game
                    </button>
                    <a href="{{ route('admin.games.index') }}"
                        class="flex-1 px-4 py-3 rounded-lg bg-dark border border-primary/30 text-primary font-bold hover:bg-primary/10 transition flex items-center justify-center">
                        <i class="fa-solid fa-times mr-2"></i>Cancel
                    </a>
                </div>
            </form>
        </div>

        <!-- Tips Section -->
        <div class="gaming-card rounded-xl p-5">
            <h3 class="font-bold gaming-title mb-3 flex items-center">
                <i class="fa-solid fa-lightbulb text-yellow-400 mr-2"></i>
                Tips for Adding Games
            </h3>
            <ul class="space-y-2 text-sm text-gray-400">
                <li class="flex items-start">
                    <i class="fa-solid fa-check-circle text-green-500 mr-2 mt-0.5"></i>
                    <span>Use a clear and recognizable game name that users can easily search for</span>
                </li>
                <li class="flex items-start">
                    <i class="fa-solid fa-check-circle text-green-500 mr-2 mt-0.5"></i>
                    <span>Make sure the slug is unique and follows a consistent naming pattern</span>
                </li>
                <li class="flex items-start">
                    <i class="fa-solid fa-check-circle text-green-500 mr-2 mt-0.5"></i>
                    <span>Upload a high-quality icon with transparent background for better visibility</span>
                </li>
                <li class="flex items-start">
                    <i class="fa-solid fa-check-circle text-green-500 mr-2 mt-0.5"></i>
                    <span>Write a compelling description that highlights key features of the game</span>
                </li>
            </ul>
        </div>
    </div>
@endsection
