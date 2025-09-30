@extends('layouts.user')

@section('title', 'Dashboard')

@section('content')
    <div class="max-w-5xl mx-auto">
        <!-- Header Dashboard -->
        <div class="mb-8">
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold gaming-title neon-text">Dashboard</h1>
                    <p class="text-gray-400 mt-1">Selamat datang kembali, <span
                            class="text-primary font-medium">{{ auth()->user()->name }}</span></p>
                </div>
                <div class="gaming-card px-5 py-3 rounded-lg flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full bg-primary/20 flex items-center justify-center">
                        <i class="fa-solid fa-coins text-yellow-400 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Saldo Anda</p>
                        <p class="text-primary font-bold text-lg">Rp{{ number_format(auth()->user()->balance, 2) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dashboard Cards -->
        <div class="grid md:grid-cols-3 gap-6">
            <!-- Top-up Game Card -->
            <a href="{{ route('user.topups.index') }}"
                class="gaming-card rounded-xl p-6 transform transition-all duration-300 hover:scale-105 group">
                <div class="flex items-center justify-between mb-4">
                    <div
                        class="w-14 h-14 rounded-lg bg-primary/20 flex items-center justify-center group-hover:bg-primary/30 transition-colors">
                        <i class="fa-solid fa-cart-plus text-3xl text-primary"></i>
                    </div>
                    <div
                        class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                        <i class="fa-solid fa-arrow-right text-primary"></i>
                    </div>
                </div>
                <h2 class="font-bold text-xl gaming-title mb-2">Top-up Game</h2>
                <p class="text-sm text-gray-400">Beli diamond, coins, dan voucher.</p>
                <div class="mt-4 h-1 w-full bg-primary/10 rounded-full overflow-hidden">
                    <div class="h-full bg-primary w-0 group-hover:w-full transition-all duration-500"></div>
                </div>
            </a>

            <!-- Transaction History Card -->
            <a href="{{ route('user.transactions.history') }}"
                class="gaming-card rounded-xl p-6 transform transition-all duration-300 hover:scale-105 group">
                <div class="flex items-center justify-between mb-4">
                    <div
                        class="w-14 h-14 rounded-lg bg-gaming-blue/20 flex items-center justify-center group-hover:bg-gaming-blue/30 transition-colors">
                        <i class="fa-solid fa-clock-rotate-left text-3xl text-gaming-blue"></i>
                    </div>
                    <div
                        class="w-10 h-10 rounded-full bg-gaming-blue/10 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                        <i class="fa-solid fa-arrow-right text-gaming-blue"></i>
                    </div>
                </div>
                <h2 class="font-bold text-xl gaming-title mb-2">Riwayat Transaksi</h2>
                <p class="text-sm text-gray-400">Cek status pesanan kamu.</p>
                <div class="mt-4 h-1 w-full bg-gaming-blue/10 rounded-full overflow-hidden">
                    <div class="h-full bg-gaming-blue w-0 group-hover:w-full transition-all duration-500"></div>
                </div>
            </a>

            <!-- Account Info Card -->
            <div class="gaming-card rounded-xl p-6 transform transition-all duration-300 hover:scale-105">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-14 h-14 rounded-lg bg-gaming-purple/20 flex items-center justify-center">
                        <i class="fa-solid fa-circle-info text-3xl text-gaming-purple"></i>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-gaming-purple/10 flex items-center justify-center">
                        <i class="fa-solid fa-user text-gaming-purple"></i>
                    </div>
                </div>
                <h2 class="font-bold text-xl gaming-title mb-2">Info Akun</h2>
                <p class="text-sm text-gray-400 mb-3">Email: {{ auth()->user()->email }}</p>
                <div class="mt-4 text-xs text-gray-500 flex items-center">
                    <i class="fa-solid fa-shield-halved text-green-500 mr-2"></i>
                    <span>Akun terverifikasi</span>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="mt-8">
            <h2 class="text-xl font-bold gaming-title mb-4">Aktivitas Terkini</h2>
            <div class="gaming-card rounded-xl p-6">
                <div class="space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-primary/10">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 rounded-full bg-primary/20 flex items-center justify-center">
                                <i class="fa-solid fa-shopping-cart text-primary text-sm"></i>
                            </div>
                            <div>
                                <p class="font-medium">Pembelian Diamond Mobile Legends</p>
                                <p class="text-xs text-gray-500">2 jam yang lalu</p>
                            </div>
                        </div>
                        <span class="text-primary font-medium">Rp 50.000</span>
                    </div>

                    <div class="flex items-center justify-between pb-3 border-b border-primary/10">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 rounded-full bg-gaming-blue/20 flex items-center justify-center">
                                <i class="fa-solid fa-wallet text-gaming-blue text-sm"></i>
                            </div>
                            <div>
                                <p class="font-medium">Top-up Saldo</p>
                                <p class="text-xs text-gray-500">Kemarin</p>
                            </div>
                        </div>
                        <span class="text-gaming-blue font-medium">Rp 100.000</span>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 rounded-full bg-gaming-purple/20 flex items-center justify-center">
                                <i class="fa-solid fa-gift text-gaming-purple text-sm"></i>
                            </div>
                            <div>
                                <p class="font-medium">Bonus Pendaftaran</p>
                                <p class="text-xs text-gray-500">3 hari yang lalu</p>
                            </div>
                        </div>
                        <span class="text-gaming-purple font-medium">Rp 10.000</span>
                    </div>
                </div>

                <div class="mt-4 text-center">
                    <a href="{{ route('user.transactions.history') }}" class="text-primary hover:underline text-sm">Lihat
                        semua aktivitas</a>
                </div>
            </div>
        </div>
    </div>
@endsection
