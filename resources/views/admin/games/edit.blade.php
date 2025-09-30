@extends('layouts.admin')

@section('title', 'Edit Game')

@section('content')
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center gap-3 mb-2">
                <a href="{{ route('admin.games.index') }}" class="text-primary hover:text-gaming-blue transition-colors">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <h1 class="text-3xl font-bold gaming-title neon-text">Edit Game</h1>
            </div>
            <p class="text-gray-400">Perbarui informasi game di bawah ini</p>
        </div>

        <!-- Game Info Card -->
        <div class="gaming-card rounded-xl p-6 mb-6">
            <div class="flex items-center gap-4">
                @if ($game->icon)
                    <img src="{{ Storage::url($game->icon) }}" alt="{{ $game->name }}"
                        class="w-16 h-16 object-contain rounded-lg bg-dark/50 p-2">
                @else
                    <div class="w-16 h-16 rounded-lg bg-primary/20 flex items-center justify-center">
                        <i class="fa-solid fa-gamepad text-2xl text-primary"></i>
                    </div>
                @endif
                <div>
                    <h3 class="text-lg font-bold gaming-title">{{ $game->name }}</h3>
                    <p class="text-sm text-gray-400">Slug: {{ $game->slug }}</p>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="text-xs px-2 py-1 bg-green-500/20 text-green-400 rounded-full">
                            <i class="fa-solid fa-circle text-xs mr-1"></i>Active
                        </span>
                        <span class="text-xs text-gray-500">
                            <i class="fa-solid fa-calendar-alt mr-1"></i>Updated {{ $game->updated_at->format('d M Y') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Form -->
        <div class="gaming-card rounded-xl p-6">
            <form method="POST" action="{{ route('admin.games.update', $game) }}" enctype="multipart/form-data">
                @csrf @method('PUT')

                <!-- Name Field -->
                <div class="mb-5">
                    <label for="name" class="block text-sm font-medium mb-2 flex items-center">
                        <i class="fa-solid fa-gamepad text-gaming-purple mr-2"></i>
                        Game Name
                        <span class="text-red-400 ml-1">*</span>
                    </label>
                    <div class="relative">
                        <input id="name" name="name" type="text" value="{{ old('name', $game->name) }}" required
                            class="w-full pl-10 pr-3 py-3 gaming-input rounded-lg focus:outline-none text-gray-100"
                            placeholder="Enter game name">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">
                            <i class="fa-solid fa-tag"></i>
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
                        <input id="slug" name="slug" type="text" value="{{ old('slug', $game->slug) }}" required
                            class="w-full pl-10 pr-3 py-3 gaming-input rounded-lg focus:outline-none text-gray-100 font-mono"
                            placeholder="game-slug-name">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">
                            <i class="fa-solid fa-hashtag"></i>
                        </span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">URL-friendly version of the game name</p>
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
                    </label>
                    <div class="relative">
                        <input id="icon" name="icon" type="file" accept="image/*"
                            class="w-full pl-10 pr-3 py-3 gaming-input rounded-lg focus:outline-none text-gray-100 file:mr-3 file:px-3 file:py-1 file:rounded file:border-0 file:bg-primary file:text-black">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">
                            <i class="fa-solid fa-upload"></i>
                        </span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Optimal size: 256x256px. Leave empty to keep current icon.</p>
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
                        <i class="fa-solid fa-align-left text-yellow-400 mr-2"></i>
                        Description
                    </label>
                    <div class="relative">
                        <textarea id="description" name="description" rows="4"
                            class="w-full pl-10 pr-3 py-3 gaming-input rounded-lg focus:outline-none text-gray-100 resize-none"
                            placeholder="Enter game description">{{ old('description', $game->description) }}</textarea>
                        <span class="absolute left-3 top-3 text-gray-500">
                            <i class="fa-solid fa-file-alt"></i>
                        </span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Brief description of the game</p>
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
                        <i class="fa-solid fa-save mr-2"></i>Update Game
                    </button>
                    <a href="{{ route('admin.games.index') }}"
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
                Once you delete a game, all associated data (top-ups, transactions) will be permanently removed.
            </p>
            <form action="{{ route('admin.games.destroy', $game) }}" method="POST" class="inline"
                onsubmit="return confirm('Apakah Anda yakin ingin menghapus game ini? Semua data terkait akan dihapus secara permanen.')">
                @csrf @method('DELETE')
                <button type="submit"
                    class="px-4 py-2 rounded-lg bg-red-500/20 border border-red-500/30 text-red-400 font-medium hover:bg-red-500/30 transition flex items-center">
                    <i class="fa-solid fa-trash mr-2"></i>Delete Game
                </button>
            </form>
        </div>
    </div>
@endsection
