@extends('layouts.admin')

@section('title', 'Edit Top-up')

@section('content')
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center gap-3 mb-2">
                <a href="{{ route('admin.topups.index') }}" class="text-primary hover:text-gaming-blue transition-colors">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <h1 class="text-3xl font-bold gaming-title neon-text">Edit Top-up</h1>
            </div>
            <p class="text-gray-400">Perbarui informasi paket top-up</p>
        </div>

        <!-- Top-up Info Card -->
        <div class="gaming-card rounded-xl p-6 mb-6">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-lg bg-primary/20 flex items-center justify-center">
                    <i class="fa-solid fa-cart-plus text-2xl text-primary"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold gaming-title">{{ $topup->package_name }}</h3>
                    <p class="text-sm text-gray-400">Game: {{ $topup->game->name }}</p>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="text-xs px-2 py-1 bg-green-500/20 text-green-400 rounded-full">
                            <i class="fa-solid fa-circle text-xs mr-1"></i>Active
                        </span>
                        <span class="text-xs text-gray-500">
                            <i class="fa-solid fa-coins mr-1"></i>Rp{{ number_format($topup->price, 2) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Form -->
        <div class="gaming-card rounded-xl p-6">
            <form method="POST" action="{{ route('admin.topups.update', $topup) }}">
                @csrf @method('PUT')

                <!-- Game Selection -->
                <div class="mb-5">
                    <label for="game_id" class="block text-sm font-medium mb-2 flex items-center">
                        <i class="fa-solid fa-gamepad text-gaming-purple mr-2"></i>
                        Game
                        <span class="text-red-400 ml-1">*</span>
                    </label>
                    <div class="relative">
                        <select id="game_id" name="game_id" required
                            class="w-full pl-10 pr-3 py-3 gaming-input rounded-lg focus:outline-none text-gray-100 appearance-none">
                            @foreach ($games as $game)
                                <option value="{{ $game->id }}" {{ $game->id == $topup->game_id ? 'selected' : '' }}>
                                    {{ $game->name }}
                                </option>
                            @endforeach
                        </select>
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">
                            <i class="fa-solid fa-gamepad"></i>
                        </span>
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 pointer-events-none">
                            <i class="fa-solid fa-chevron-down"></i>
                        </span>
                    </div>
                    @error('game_id')
                        <div class="text-red-400 text-xs mt-1 flex items-center">
                            <i class="fa-solid fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Package Name -->
                <div class="mb-5">
                    <label for="package_name" class="block text-sm font-medium mb-2 flex items-center">
                        <i class="fa-solid fa-tag text-gaming-blue mr-2"></i>
                        Package Name
                        <span class="text-red-400 ml-1">*</span>
                    </label>
                    <div class="relative">
                        <input id="package_name" name="package_name" type="text"
                            value="{{ old('package_name', $topup->package_name) }}" required
                            class="w-full pl-10 pr-3 py-3 gaming-input rounded-lg focus:outline-none text-gray-100"
                            placeholder="e.g., 100 Diamonds, Weekly Pass">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">
                            <i class="fa-solid fa-cube"></i>
                        </span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Nama paket yang akan ditampilkan kepada user</p>
                    @error('package_name')
                        <div class="text-red-400 text-xs mt-1 flex items-center">
                            <i class="fa-solid fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Price -->
                <div class="mb-6">
                    <label for="price" class="block text-sm font-medium mb-2 flex items-center">
                        <i class="fa-solid fa-coins text-yellow-400 mr-2"></i>
                        Price (IDR)
                        <span class="text-red-400 ml-1">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">
                            <span class="text-sm">Rp</span>
                        </div>
                        <input id="price" name="price" type="number" step="0.01"
                            value="{{ old('price', $topup->price) }}" required
                            class="w-full pl-12 pr-3 py-3 gaming-input rounded-lg focus:outline-none text-gray-100"
                            placeholder="0.00">
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Harga dalam Rupiah (contoh: 10000.00)</p>
                    @error('price')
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
                        <i class="fa-solid fa-save mr-2"></i>Update Top-up
                    </button>
                    <a href="{{ route('admin.topups.index') }}"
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
                Once you delete a top-up package, all associated transaction data will be affected.
            </p>
            <form action="{{ route('admin.topups.destroy', $topup) }}" method="POST" class="inline"
                onsubmit="return confirm('Apakah Anda yakin ingin menghapus paket top-up ini?')">
                @csrf @method('DELETE')
                <button type="submit"
                    class="px-4 py-2 rounded-lg bg-red-500/20 border border-red-500/30 text-red-400 font-medium hover:bg-red-500/30 transition flex items-center">
                    <i class="fa-solid fa-trash mr-2"></i>Delete Top-up Package
                </button>
            </form>
        </div>
    </div>
@endsection
