@extends('layouts.user')

@section('title', 'Pilih Game')

@section('content')
    <div class="max-w-5xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold gaming-title neon-text mb-2">Pilih Game</h1>
            <p class="text-gray-400">Pilih game favoritmu untuk mulai top-up</p>
        </div>

        <!-- Games Grid -->
        <div class="grid md:grid-cols-4 gap-6">
            @foreach ($games as $game)
                <a href="{{ route('user.topups.packages', $game) }}"
                    class="gaming-card rounded-xl p-5 transform transition-all duration-300 hover:scale-105 hover:shadow-lg group">
                    <!-- Game Icon Container -->
                    <div class="relative mb-4 overflow-hidden rounded-lg bg-black/50 h-32 flex items-center justify-center">
                        @if ($game->icon)
                            <img src="{{ Storage::url($game->icon) }}" alt="{{ $game->name }}"
                                class="w-full h-full object-contain transition-transform duration-500 group-hover:scale-110">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <i class="fa-solid fa-gamepad text-5xl text-primary opacity-70"></i>
                            </div>
                        @endif

                        <!-- Hover Overlay -->
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end justify-center pb-3">
                            <span class="text-primary font-bold text-sm">Top-up Sekarang</span>
                        </div>

                        <!-- Glow Effect -->
                        <div
                            class="absolute inset-0 rounded-lg border border-primary/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none">
                        </div>
                    </div>

                    <!-- Game Name -->
                    <h2 class="font-bold text-center gaming-title text-lg group-hover:text-primary transition-colors">
                        {{ $game->name }}</h2>

                    <!-- Game Stats (Optional) -->
                    {{-- <div class="mt-2 flex justify-center space-x-2">
                        <span class="text-xs px-2 py-1 bg-primary/10 rounded-full text-primary/70">
                            <i class="fa-solid fa-star mr-1"></i>4.8
                        </span>
                        <span class="text-xs px-2 py-1 bg-gaming-blue/10 rounded-full text-gaming-blue/70">
                            <i class="fa-solid fa-fire mr-1"></i>Populer
                        </span>
                    </div> --}}
                </a>
            @endforeach
        </div>

        <!-- Empty State -->
        @if ($games->isEmpty())
            <div class="gaming-card rounded-xl p-12 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-primary/20 mb-4">
                    <i class="fa-solid fa-gamepad text-2xl text-primary"></i>
                </div>
                <h3 class="text-xl font-bold gaming-title mb-2">Belum Ada Game Tersedia</h3>
                <p class="text-gray-400 mb-6">Game akan segera tersedia. Silakan cek kembali nanti.</p>
                <a href="{{ route('user.dashboard') }}"
                    class="px-4 py-2 rounded-lg bg-primary text-black font-bold hover:bg-green-500 transition gaming-button inline-block">
                    <i class="fa-solid fa-arrow-left mr-2"></i>Kembali ke Dashboard
                </a>
            </div>
        @endif
    </div>
@endsection
