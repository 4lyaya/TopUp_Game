@extends('layouts.user')

@section('title', 'Beli ' . $topup->package_name)

@section('content')
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center gap-3 mb-2">
                <a href="{{ route('user.topups.packages', $topup->game) }}"
                    class="text-primary hover:text-gaming-blue transition-colors">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <h1 class="text-3xl font-bold gaming-title neon-text">Form Pembelian</h1>
            </div>
            <p class="text-gray-400">Lengkapi data berikut untuk melanjutkan pembelian</p>
        </div>

        <!-- Package Info Card -->
        <div class="gaming-card rounded-xl p-6 mb-6">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <p class="text-sm text-gray-400 mb-1">Paket</p>
                    <h2 class="text-xl font-bold gaming-title">{{ $topup->package_name }}</h2>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-400 mb-1">Harga</p>
                    <p class="text-2xl font-bold text-primary">Rp{{ number_format($topup->price, 2) }}</p>
                </div>
            </div>

            <div class="flex items-center justify-between pt-4 border-t border-primary/10">
                <div class="flex items-center text-sm">
                    <i class="fa-solid fa-gamepad text-primary mr-2"></i>
                    <span class="text-gray-400">Game:</span>
                    <span class="ml-1 font-medium">{{ $topup->game->name }}</span>
                </div>
                <div class="flex items-center text-sm">
                    <i class="fa-solid fa-bolt text-gaming-blue mr-2"></i>
                    <span class="text-gray-400">Proses:</span>
                    <span class="ml-1 font-medium text-gaming-blue">Instan</span>
                </div>
            </div>
        </div>

        <!-- Purchase Form -->
        <div class="gaming-card rounded-xl p-6">
            <form action="{{ route('user.topups.purchase.post', $topup) }}" method="POST">
                @csrf

                <!-- Game User ID -->
                <div class="mb-5">
                    <label for="game_user_id" class="block text-sm font-medium mb-2 flex items-center">
                        <i class="fa-solid fa-user text-primary mr-2"></i>
                        User ID Game
                        <span class="text-red-400 ml-1">*</span>
                    </label>
                    <div class="relative">
                        <input id="game_user_id" name="game_user_id" type="text" required
                            class="w-full pl-10 pr-3 py-3 gaming-input rounded-lg focus:outline-none text-gray-100"
                            placeholder="Contoh: 12345678">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">
                            <i class="fa-solid fa-id-card"></i>
                        </span>
                    </div>
                    @error('game_user_id')
                        <div class="text-red-400 text-xs mt-1 flex items-center">
                            <i class="fa-solid fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Game Server ID -->
                <div class="mb-6">
                    <label for="game_server_id" class="block text-sm font-medium mb-2 flex items-center">
                        <i class="fa-solid fa-server text-gaming-blue mr-2"></i>
                        Server ID (opsional)
                    </label>
                    <div class="relative">
                        <input id="game_server_id" name="game_server_id" type="text"
                            class="w-full pl-10 pr-3 py-3 gaming-input rounded-lg focus:outline-none text-gray-100"
                            placeholder="Contoh: 1234 (kosongkan jika tidak ada)">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">
                            <i class="fa-solid fa-globe"></i>
                        </span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Beberapa game memerlukan server ID untuk proses top-up</p>
                </div>

                <!-- User Balance Info -->
                <div class="mb-6 p-4 bg-dark/50 rounded-lg border border-primary/20">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <i class="fa-solid fa-wallet text-yellow-400 mr-2"></i>
                            <span class="text-sm">Saldo Anda</span>
                        </div>
                        <span class="font-bold text-primary">Rp{{ number_format(auth()->user()->balance, 2) }}</span>
                    </div>

                    @if (auth()->user()->balance < $topup->price)
                        <div class="mt-2 text-xs text-red-400 flex items-center">
                            <i class="fa-solid fa-exclamation-triangle mr-1"></i>
                            Saldo Anda tidak mencukupi untuk pembelian ini
                        </div>
                    @endif
                </div>

                <!-- Submit Button -->
                <button type="submit"
                    class="w-full py-3 rounded-lg bg-primary text-black font-bold hover:bg-green-500 transition gaming-button @if (auth()->user()->balance < $topup->price) opacity-50 cursor-not-allowed @endif"
                    @if (auth()->user()->balance < $topup->price) disabled @endif>
                    <i class="fa-solid fa-cart-shopping mr-2"></i>
                    @if (auth()->user()->balance < $topup->price)
                        Saldo Tidak Mencukupi
                    @else
                        Lanjutkan Pembayaran
                    @endif
                </button>
            </form>
        </div>

        <!-- Important Notes -->
        <div class="mt-6 p-4 bg-yellow-900/20 border border-yellow-500/30 rounded-lg">
            <h3 class="font-bold text-yellow-400 mb-2 flex items-center">
                <i class="fa-solid fa-exclamation-circle mr-2"></i>
                Penting!
            </h3>
            <ul class="text-sm text-yellow-300/80 space-y-1">
                <li>• Pastikan User ID dan Server ID sudah benar sebelum melakukan pembelian</li>
                <li>• Kesalahan input data bukan tanggung jawab kami</li>
                <li>• Proses top-up biasanya memakan waktu 1-5 menit</li>
            </ul>
        </div>
    </div>
@endsection
