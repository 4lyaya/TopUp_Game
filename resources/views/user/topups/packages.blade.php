@extends('layouts.user')

@section('title', 'Paket ' . $game->name)

@section('content')
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <a href="{{ route('user.topups.index') }}"
                            class="text-primary hover:text-gaming-blue transition-colors">
                            <i class="fa-solid fa-arrow-left"></i>
                        </a>
                        <h1 class="text-3xl font-bold gaming-title neon-text">Paket Top-up {{ $game->name }}</h1>
                    </div>
                    <p class="text-gray-400">Pilih paket yang sesuai dengan kebutuhanmu</p>
                </div>

                <!-- Game Info -->
                <div class="gaming-card px-4 py-3 rounded-lg flex items-center gap-3">
                    @if ($game->icon)
                        <img src="{{ Storage::url($game->icon) }}" alt="{{ $game->name }}"
                            class="w-10 h-10 object-contain">
                    @else
                        <div class="w-10 h-10 rounded-lg bg-primary/20 flex items-center justify-center">
                            <i class="fa-solid fa-gamepad text-primary"></i>
                        </div>
                    @endif
                    <div>
                        <p class="text-xs text-gray-400">Game</p>
                        <p class="font-medium">{{ $game->name }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Packages Grid -->
        <div class="grid md:grid-cols-3 gap-6">
            @foreach ($topups as $topup)
                <div
                    class="gaming-card rounded-xl p-5 transform transition-all duration-300 hover:scale-105 hover:shadow-lg flex flex-col justify-between group">
                    <!-- Package Header -->
                    <div class="mb-4">
                        <div class="flex items-center justify-between mb-2">
                            <h2 class="font-bold text-xm gaming-title truncate">
                                {{ $topup->package_name }}
                            </h2>
                            <span
                                class="flex items-center text-xs font-medium px-2 py-1 bg-primary/10 text-primary rounded-full">
                                <i class="fa-solid fa-tag mr-1 text-[10px]"></i>
                                Best Value
                            </span>
                        </div>

                        <!-- Package Details -->
                        <div class="space-y-2 mt-4">
                            <div class="flex items-center text-sm">
                                <i class="fa-solid fa-coins text-yellow-400 mr-2"></i>
                                <span class="text-gray-400">Harga:</span>
                                <span class="ml-auto font-bold text-primary">Rp{{ number_format($topup->price, 2) }}</span>
                            </div>

                            <div class="flex items-center text-sm">
                                <i class="fa-solid fa-bolt text-gaming-blue mr-2"></i>
                                <span class="text-gray-400">Proses:</span>
                                <span class="ml-auto font-medium">Instan</span>
                            </div>

                            <div class="flex items-center text-sm">
                                <i class="fa-solid fa-shield-halved text-green-500 mr-2"></i>
                                <span class="text-gray-400">Garansi:</span>
                                <span class="ml-auto font-medium">100%</span>
                            </div>
                        </div>
                    </div>

                    <!-- Purchase Button -->
                    <a href="{{ route('user.topups.purchase', $topup) }}"
                        class="mt-4 inline-block w-full text-center py-3 rounded-lg bg-primary text-black font-bold hover:bg-green-500 transition gaming-button">
                        <i class="fa-solid fa-shopping-cart mr-2"></i>Beli Sekarang
                    </a>

                    <!-- Hover Effect -->
                    <div
                        class="absolute inset-0 rounded-xl border border-primary/30 opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none">
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Empty State -->
        @if ($topups->isEmpty())
            <div class="gaming-card rounded-xl p-12 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-primary/20 mb-4">
                    <i class="fa-solid fa-box-open text-2xl text-primary"></i>
                </div>
                <h3 class="text-xl font-bold gaming-title mb-2">Belum Ada Paket Tersedia</h3>
                <p class="text-gray-400 mb-6">Paket untuk game ini akan segera tersedia. Silakan cek kembali nanti.</p>
                <a href="{{ route('user.topups.index') }}"
                    class="px-4 py-2 rounded-lg bg-primary text-black font-bold hover:bg-green-500 transition gaming-button inline-block">
                    <i class="fa-solid fa-arrow-left mr-2"></i>Kembali ke Daftar Game
                </a>
            </div>
        @endif

        <!-- Game Tips -->
        <div class="mt-8 gaming-card rounded-xl p-5">
            <h3 class="font-bold gaming-title mb-3 flex items-center">
                <i class="fa-solid fa-lightbulb text-yellow-400 mr-2"></i>
                Tips Top-up {{ $game->name }}
            </h3>
            <ul class="space-y-2 text-sm text-gray-400">
                <li class="flex items-start">
                    <i class="fa-solid fa-check-circle text-green-500 mr-2 mt-0.5"></i>
                    <span>Pastikan ID Game dan Server sudah benar sebelum melakukan pembelian</span>
                </li>
                <li class="flex items-start">
                    <i class="fa-solid fa-check-circle text-green-500 mr-2 mt-0.5"></i>
                    <span>Proses top-up biasanya memakan waktu 1-5 menit</span>
                </li>
                <li class="flex items-start">
                    <i class="fa-solid fa-check-circle text-green-500 mr-2 mt-0.5"></i>
                    <span>Simpan bukti transaksi untuk klaim garansi jika terjadi masalah</span>
                </li>
            </ul>
        </div>
    </div>
@endsection
